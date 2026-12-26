# Checklist — subir o servidor (sábado, 2026-12-19)

Software Factory OS, repositório em `~/ia_server/software-factory-os` (último commit `f99aea5`; `test-linux` 19/19 em `749cf7e`).
Fontes: `OPERATIONS.md` ("Primeiro acesso", "Preparação do host", "BIOS"), `HANDOFF.md` §5, `ROADMAP.md` §5.
Meta do dia: **Fases 00, 01 e 02** (servidor acessível por ssh com chave, firewall, Docker e GPU funcionando).
O resto (Fase 04 em diante, contas do Claude) fica para depois, com a base pronta.

Hardware previsto: Ryzen 7 5700X, ASUS TUF B550M-PLUS, 32 GB DDR4, RTX 3060 12 GB, SSD SanDisk.

---

## Hoje à noite, no Mac (≈ 30 min)

- [ ] **Pendrive do Ubuntu Server 24.04 LTS (amd64)**, gravado com o balenaEtcher ou `dd`. Só se o SSD vier vazio ou
      se você já autoriza formatar (D-04). Se o SSD tiver um sistema com dados, não formate: rode a Fase 00 nele antes.
- [ ] **Pendrive do primeiro acesso:** copiar `~/ia_server/servidor-primeiro-acesso.sh`.
      - Já conferido em 2026-12-18: é igual ao `scripts/server-bootstrap.sh` atual e traz a chave `~/.ssh/id_ed25519.pub`.
      - A impressão digital dessa chave é `SHA256:DLVoOW+H2JO+ZKNRCI5UMHaaXVboc8tA+S4fhpM2EPU`.
      - Pode ser o mesmo pendrive do Ubuntu? Não: o Etcher apaga tudo. Use outro, ou copie depois de instalar.
- [x] **Pacote do repositório** (sem remoto, vai por arquivo): **já gerado** em `~/ia_server/sfos.bundle` (2,1 MB,
      `main` em `f99aea5`, clone de teste conferido). Se houver commit novo até amanhã, gere de novo:

```bash
git -C ~/ia_server/software-factory-os bundle create ~/ia_server/sfos.bundle --all
```

- [ ] **Roteador:**
      - Anotar a faixa da LAN (ex.: `192.168.1.0/24`). Ela vira o `SFOS_LAN_CIDR`.
      - Separar um IP fixo para reservar ao servidor por DHCP, assim que ele aparecer na rede.
      - Nada de UPnP, DMZ ou porta aberta na WAN.
- [ ] **Cofre de senhas:** deixar pronta uma entrada "Software Factory OS". Na Fase 04 entram nela, juntos,
      `restic_password`, `harness_session_key` e `totp_seal_key`.

---

## Amanhã, no servidor

### 1. Montagem e BIOS (ASUS TUF B550M-PLUS)

- [ ] Fonte instalada, cabos da GPU (PCIe 8 pinos) e da placa-mãe (24 + 8 pinos) firmes. Cabo de rede na LAN, não Wi-Fi.
- [ ] *Advanced → APM Configuration → Restore AC Power Loss = **Power On***.
- [ ] *SVM Mode* = **Enabled** e *IOMMU* = **Enabled**.
- [ ] Conferir na BIOS se ela vê os 32 GB e o SSD. Nenhuma mudança de BIOS é feita por script.

### 2. Instalar o Ubuntu Server 24.04 LTS

- [ ] Criar o usuário operador (o seu, não root).
- [ ] Marcar **Install OpenSSH server** (se esquecer, o script do passo 3 instala).
- [ ] **Não** marcar o snap `docker` na lista "Featured server snaps". O `host-prep` instala o Docker do repositório
      oficial e recusa pacotes `docker.io`/`containerd`.
- [ ] **Não** marcar drivers de terceiros e não instalar driver NVIDIA à mão. Driver pelo `.run` ou duas séries
      instaladas fazem o `host-prep` recusar (saída 4). O passo `nvidia` instala o driver certo.
- [ ] Usar o disco inteiro do SSD (sem LVM criptografado: o servidor tem de religar sozinho depois de uma queda de luz).

### 3. Primeiro acesso (no teclado do servidor)

```bash
lsblk                       # achar o pendrive, ex.: sdb1
sudo mount /dev/sdb1 /mnt && cd /mnt
sudo bash servidor-primeiro-acesso.sh
```

- [ ] Ele mostra o plano e pergunta duas coisas: se continua e se libera sudo sem senha por 8 h. Confira a hora que
      ele mostra antes de aceitar.
- [ ] **Anotar** o que ele mostra no fim: usuário, IP, porta e **impressão digital da chave do servidor**.
- [ ] No roteador: reservar por DHCP o IP que ele mostrou.

### 4. Entrar pelo Mac

```bash
ssh <usuario>@<ip-do-servidor>
```

- [ ] Conferir que a impressão digital e a hora batem com o que o script mostrou.
- [ ] Use sempre `ssh` comum: nada de `mosh`, terminal do VS Code Remote, tmux ou screen nos passos de ssh e firewall.

### 5. Levar o repositório

No Mac:

```bash
scp ~/ia_server/sfos.bundle <usuario>@<ip-do-servidor>:~
```

No servidor:

```bash
sudo install -d -m 0755 /srv/software-factory
sudo install -d -o "$USER" -g "$USER" /srv/software-factory/infra
git clone ~/sfos.bundle /srv/software-factory/infra
cd /srv/software-factory/infra && git log -1 --oneline   # tem de mostrar f99aea5
sudo apt-get install -y make shellcheck python3        # o validate e o host-prep usam
```

### 6. Fase 00 — inventário (só leitura)

> A pasta de saída fica fora do repositório: dentro do clone (uma árvore git) o `preflight` recusa, porque o
> inventário bruto (IPs, usuários, portas abertas) não pode ir para commit (doc corrigida em `f99aea5`).

```bash
sudo scripts/preflight.sh --out ~/sfos-preflight --check-egress
```

No Mac, trazer o relatório para revisarmos juntos:

```bash
scp -r <usuario>@<ip-do-servidor>:~/sfos-preflight ~/ia_server/
```

- [ ] Relatório revisado. CPU, placa, RAM ≈ 32 GB, RTX 3060 12 GB, SSD saudável, IOMMU ativo (critério A01).
- [ ] **D-04** confirmada (Ubuntu 24.04 fica). **D-05:** onde fica o disco de backup externo (pode esperar; só a
      Fase 14 precisa dele).

### 7. Fase 01 — host (SSH só com chave e firewall)

Sessão 1 (a que você já tem aberta pelo Mac; deixe aberta até o fim):

```bash
cd /srv/software-factory/infra
export SFOS_LAN_CIDR=192.168.1.0/24        # a SUA faixa da LAN
sudo -E scripts/host-prep.sh phase01       # dry run: ler as diferenças; "REFUSED" diz o que falta
```

Sessão 2 (nova aba no Mac, **com a chave**):

```bash
cd /srv/software-factory/infra && sudo APPLY=1 scripts/host-prep.sh confirm-ssh
```

De volta à sessão 1:

```bash
sudo -E APPLY=1 scripts/host-prep.sh phase01
```

- [ ] Sessão 3 com a chave entra.
- [ ] `ssh -o PubkeyAuthentication=no <usuario>@<ip>` é **recusado**.
- [ ] Só então fechar as outras sessões. Guardar a saída de
      `sudo sshd -T | grep -E 'passwordauth|permitroot|kbdinter|allowusers'`.
- [ ] Se trancar: pelo teclado do servidor, `sudo nft delete table inet sfos_host` reabre a entrada
      (desfazer completo em OPERATIONS, "Desfazer pelo console").

### 8. Fase 02 — Docker e GPU

```bash
sudo scripts/host-prep.sh phase02          # dry run
sudo APPLY=1 scripts/host-prep.sh phase02  # sai 3 quando o driver NVIDIA pede reinício: é o esperado
sudo reboot
```

Depois do reinício (ssh de novo):

```bash
cd /srv/software-factory/infra
sudo APPLY=1 scripts/host-prep.sh phase02  # confere o nvidia-smi
sudo APPLY=1 scripts/host-prep.sh phase02  # segunda vez: tem de terminar com "changes: 0"
nvidia-smi
docker run --rm --gpus all ubuntu:24.04 nvidia-smi   # GPU dentro de um container (A08)
```

- [ ] Antes da repetição pós-reboot (que agora também roda o passo `sandbox`, Docker rootless do `sfos-sandbox`):
      `iptables --version` funciona e `grep -E 'nf_tables|ip_tables' /proc/modules` encontra o módulo.
- [ ] Se a Fase 02 parar no `nvidia` (saída 2 ou 4), o `sandbox` roda sozinho: `sudo APPLY=1 scripts/host-prep.sh docker sandbox`.
- [ ] Depois: `grep -c -- --iptables=false ~sfos-sandbox/.config/systemd/user/docker.service` dá 0 (rode com sudo).
      Lista completa em `evidence/phase-01/host-prep-sandbox.md`, "First run on the server".
- [ ] `nvidia-smi` mostra a RTX 3060 no host **e** no container.
- [ ] Testar uma queda de luz simulada (tirar da tomada, religar): ele sobe sozinho e o ssh volta.

**Fim da meta do dia.** Nesse ponto o servidor está pronto para as Fases 04 (subir a pilha), 06 (Qwen4) e 07
(contas do Claude), que fazemos juntos pelo ssh.

---

## Se der tempo: Fase 04 (núcleo da pilha)

```bash
cd /srv/software-factory/infra
cp .env.example .env                       # SFOS_LAN_BIND fica 127.0.0.1 até a Fase 05
SFOS_ROOT=/srv/software-factory make layout && sudo APPLY=1 SFOS_ROOT=/srv/software-factory make layout
make secrets && sudo APPLY=1 make secrets
make validate
make up && make ps
```

- [ ] Guardar no cofre, **juntos**, `restic_password`, `harness_session_key` e `totp_seal_key` (de
      `/srv/software-factory/secrets`). Sem a chave de selo, o TOTP só volta com `reset-totp`.

## O que precisa de você (não é feito por script)

- Ligar o servidor, BIOS, instalação do Ubuntu, rodar o script do primeiro acesso no teclado.
- Aceitar cada `APPLY=1` depois de ler o dry run.
- Logins das contas (Claude, NVIDIA, Cloudflare) e o domínio (D-03): só quando chegarmos às Fases 05 e 07.
