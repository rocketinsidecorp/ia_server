#!/usr/bin/env bash
# server-bootstrap.sh - first access: lets the owner's Mac reach the new server over ssh, with a key.
#
# Run it ON THE SERVER (Ubuntu), at its keyboard, from the account that will operate the factory:
#   sudo bash server-bootstrap.sh            # shows the plan, asks, applies, prints what to tell the Mac
#   sudo bash server-bootstrap.sh --revoke   # removes the temporary passwordless sudo right away
#
# It only: installs and starts openssh-server when missing, adds ONE public key to the operator's
# authorized_keys, opens the ssh port to the LAN if ufw is active, and, if the owner says yes to a separate
# question, grants passwordless sudo that ends after SUDO_HOURS twice over: a timer that does not depend on
# the clock removes the rule, and sudo itself stops honouring it (NOTAFTER), which also holds after a reboot.
# Every run starts by removing an earlier grant: without a new yes, none is left.
# It changes nothing in sshd_config: hardening (key only, firewall) is scripts/host-prep.sh, run afterwards.
# No secret is in this file or leaves the server. Idempotent.
#
# Environment: SFOS_MAC_PUBKEY (the Mac's public key, when not filled in below), SUDO_HOURS (1-24, default 8).
# Options: --yes (no questions, no sudo grant), --yes --sudo (no questions, with the grant), --revoke.
# Exit: 0 ok | 2 usage error or failure | 4 refused or declined (nothing changed).
set -uo pipefail

MAC_PUBKEY='ssh-ed25519 AAAAC3NzaC1lZDI1NTE5AAAAINtFXQowtd7AZTmHoA6Xx53uxiKXsYdBYzW4VXwGVxfL'
SUDO_HOURS="${SUDO_HOURS:-8}"
SUDOERS=/etc/sudoers.d/90-sfos-bootstrap
TIMER=sfos-bootstrap-sudo

die() { printf 'ERRO: %s\n' "$2" >&2; exit "$1"; }
say() { printf '%s\n' "$*"; }
revoke() {
  rm -f "$SUDOERS" || die 2 "não consegui remover $SUDOERS"
  systemctl stop "$TIMER.timer" > /dev/null 2>&1 || true # absent unless a grant is pending
}
ask() { # QUESTION : only an explicit s/sim is a yes
  local a=""
  printf '%s [s/N] ' "$1"
  read -r a < /dev/tty || a=""
  case $a in s | S | sim | Sim | SIM) return 0 ;; *) return 1 ;; esac
}

YES=0 GRANT=0 REVOKE=0
for a in "$@"; do
  case $a in
    --yes) YES=1 ;;
    --sudo) GRANT=1 ;;
    --revoke) REVOKE=1 ;;
    *) die 2 "opção desconhecida: $a" ;;
  esac
done
if [ "$GRANT" = 1 ] && [ "$YES" = 0 ]; then die 2 "--sudo só vale junto com --yes"; fi

[ "$(id -u)" = 0 ] || die 2 "rode com sudo: sudo bash $0"
if [ "$REVOKE" = 1 ]; then
  revoke
  say "Sudo temporário removido. O acesso ssh por chave continua."
  exit 0
fi

OP="${SUDO_USER:-}"
if [ -z "$OP" ] || [ "$OP" = root ]; then
  die 4 "entre com o seu usuário e rode com sudo (root direto não serve: o ssh de root será desligado)"
fi
[[ $OP =~ ^[a-z_][a-z0-9_-]*$ ]] || die 4 "nome de usuário não suportado: $OP"
OP_HOME=$(getent passwd "$OP" | cut -d: -f6)
if [ -z "$OP_HOME" ] || [ ! -d "$OP_HOME" ]; then die 4 "usuário $OP sem pasta pessoal"; fi
[ "$(id -u "$OP")" -ge 1000 ] || die 4 "$OP é uma conta de sistema; use a sua conta"
id -nG "$OP" | tr ' ' '\n' | grep -qx sudo || die 4 "$OP não está no grupo sudo; use a conta criada na instalação"
[[ $SUDO_HOURS =~ ^([1-9]|1[0-9]|2[0-4])$ ]] || die 2 "SUDO_HOURS tem de ser de 1 a 24"
command -v apt-get > /dev/null || die 4 "só Ubuntu/Debian"

# One plain ed25519 key: no options (command=, from=), no second line, and ssh-keygen must accept it.
[[ $MAC_PUBKEY =~ ^ssh-ed25519\ [A-Za-z0-9+/=]+(\ [A-Za-z0-9@._-]+)?$ ]] \
  || die 2 "falta a chave pública do Mac (ssh-ed25519) neste arquivo ou em SFOS_MAC_PUBKEY"
KEY_BODY=$(cut -d' ' -f1,2 <<< "$MAC_PUBKEY")

# shellcheck source=/dev/null
. /etc/os-release
[ "${VERSION_ID:-}" = 24.04 ] || say "AVISO: o projeto usa Ubuntu 24.04; este é ${PRETTY_NAME:-desconhecido}."

# every LAN this machine is on, bridges of containers and VMs aside
# shellcheck disable=SC2016 # awk's $0
NICS='$0 !~ / (docker|br-|veth|virbr|lxd)/'
ADDRS=$(ip -4 -o addr show scope global | awk "$NICS"' { sub("/.*", "", $4); print $4 }')
LANS=$(ip -4 route show proto kernel scope link | awk "$NICS"' { print $1 }')
if [ -z "$ADDRS" ] || [ -z "$LANS" ]; then die 4 "sem rede: ligue o cabo e rode de novo (nada mudou)"; fi

say "Este script vai:"
say "  1. instalar e ligar o servidor ssh (openssh-server), se faltar. Até a Fase 01 ele aceita também"
say "     login com senha: use uma senha forte e não abra portas no roteador"
say "  2. autorizar a chave pública do Mac na conta $OP"
say "  3. liberar a porta do ssh para a rede local, se o ufw estiver ativo"
if [ "$YES" = 0 ]; then
  ask "Continuar?" || die 4 "cancelado; nada mudou"
  say ""
  say "O Claude, pelo Mac, precisa de sudo para configurar o servidor. Posso liberar sudo SEM SENHA para"
  say "$OP por $SUDO_HOURS h. Nesse prazo, quem tiver a chave do Mac, e qualquer programa"
  say "rodando como $OP, controla o servidor inteiro. O que for instalado nesse prazo continua depois."
  say "A liberação acaba sozinha; para cortar antes: sudo rm $SUDOERS"
  say ""
  say "Hora deste servidor: $(date '+%d/%m/%Y %H:%M (%Z)'). Se estiver errada, responda N e acerte antes."
  if ask "Liberar sudo temporário?"; then GRANT=1; fi
fi

revoke

# 1. sshd
if ! command -v sshd > /dev/null && [ ! -x /usr/sbin/sshd ]; then
  apt-get update || die 2 "apt-get update falhou (confira a internet e a hora do servidor: $(date))"
  DEBIAN_FRONTEND=noninteractive apt-get install -y openssh-server || die 2 "não instalei o openssh-server"
fi
if systemctl cat ssh.socket > /dev/null 2>&1; then unit=ssh.socket; else unit=ssh.service; fi
# a running ssh.service already holds the port: starting the socket on top of it would fail
if ! systemctl is-active --quiet ssh.service; then
  systemctl enable --now "$unit" || die 2 "não consegui ligar $unit"
fi
mkdir -p /run/sshd
eff=$(/usr/sbin/sshd -T -C "user=$OP,host=lan,addr=${ADDRS%%$'\n'*}") || die 2 "sshd -T falhou: configuração do ssh inválida"
PORT=$(awk '$1 == "port" { print $2; exit }' <<< "$eff")
grep -qx 'pubkeyauthentication yes' <<< "$eff" || die 2 "o sshd deste servidor não aceita login por chave"
grep -qE '^authorizedkeysfile (.* )?(%h/)?\.ssh/authorized_keys( |$)' <<< "$eff" || die 2 "o sshd deste servidor lê as chaves de outro lugar"
if grep -qE '^(allow|deny)(users|groups) ' <<< "$eff"; then say "AVISO: o sshd deste servidor limita quem entra; se o Mac for recusado, é isso."; fi

# 2. key: written as the operator, never as root, so a link in the home cannot redirect the write
# shellcheck disable=SC2016 # expanded by the inner bash, as the operator
runuser -u "$OP" -- env H="$OP_HOME" KEY="$MAC_PUBKEY" BODY="${KEY_BODY//+/\\+}" bash -c '
  set -eu
  umask 077
  mkdir -p "$H/.ssh"
  chmod 700 "$H/.ssh"
  f=$H/.ssh/authorized_keys
  touch "$f"
  chmod 600 "$f"
  # only a plain line counts: the same key after options (from=, command=) may not let the Mac in
  if grep -qE "^$BODY( |\$)" "$f"; then exit 0; fi
  if [ -s "$f" ] && [ -n "$(tail -c1 "$f")" ]; then echo >> "$f"; fi
  printf "%s\n" "$KEY" >> "$f"
' || die 2 "não consegui gravar a chave em $OP_HOME/.ssh/authorized_keys"

# 3. firewall
if command -v ufw > /dev/null && LC_ALL=C ufw status | grep -q '^Status: active'; then
  while read -r lan; do
    ufw allow from "$lan" to any port "$PORT" proto tcp || die 2 "o ufw recusou a regra do ssh"
  done <<< "$LANS"
fi

# 4. temporary sudo: the timer is set and visudo has checked the rule before it is put in place
grant() {
  local until tmp
  until=$(date -u -d "+$SUDO_HOURS hours" +%Y%m%d%H%M%SZ) || return 1
  # a name with a dot is ignored by sudo's includedir, so the file is never live before the mv
  tmp=$(mktemp /etc/sudoers.d/.sfos.XXXXXX) || return 1
  printf '%s ALL=(ALL:ALL) NOTAFTER=%s NOPASSWD: ALL\n' "$OP" "$until" > "$tmp"
  chmod 440 "$tmp"
  if visudo -cqf "$tmp" \
    && systemd-run --quiet --collect --unit="$TIMER" --on-active="${SUDO_HOURS}h" /bin/rm -f "$SUDOERS" \
    && mv "$tmp" "$SUDOERS"; then return 0; fi
  rm -f "$tmp"
  return 1
}
if [ "$GRANT" = 1 ] && ! grant; then GRANT=0; say "AVISO: não consegui liberar o sudo temporário; nada foi liberado."; fi

# what is true now, not what was asked: -k ignores the password typed a moment ago
if ! runuser -u "$OP" -- sudo -k -n true 2> /dev/null; then sudo_state="com senha"
elif [ "$GRANT" = 1 ]; then sudo_state="sem senha até $(date -d "+$SUDO_HOURS hours" '+%d/%m/%Y %H:%M (%Z)')"
else sudo_state="SEM SENHA e sem prazo, por uma regra que já existia neste servidor"; fi

say ""
say "PRONTO. Mande isto para o Claude no Mac:"
say "  usuário:   $OP"
say "  endereço:  $(tr '\n' ' ' <<< "$ADDRS")"
say "  porta:     $PORT"
say "  impressão: $(ssh-keygen -lf /etc/ssh/ssh_host_ed25519_key.pub | awk '{ print $2 }')"
say "  sudo:      $sudo_state"
say "  hora:      $(date '+%d/%m/%Y %H:%M (%Z)')"
