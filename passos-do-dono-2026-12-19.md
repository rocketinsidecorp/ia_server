# Passos que ficaram com você — servidor `rocket` (2026-12-19)

O que já roda no servidor (`192.168.1.58`): Postgres, Caddy (painel na LAN), harness (API e agendador), os três
runners do Claude (A, B e Revisão, esperando login), Uptime Kuma, Prometheus, Grafana, node-exporter e o
**Qwen4-35B-A3B local na GPU** (`llama`, ~42 tok/s, contexto 32K, só na rede interna).

Ordem sugerida: 1 → 2 → 3 → 4 (Cloudflare) → 5. Os itens 6 a 8 podem ficar para outro dia.

---

## 1. Guardar os três segredos no cofre (agora)

Na entrada "Software Factory OS" do seu cofre de senhas, **juntos**. No Mac:

```bash
ssh bonjorno@192.168.1.58 'sudo cat /srv/software-factory/secrets/restic_password'
```
```bash
ssh bonjorno@192.168.1.58 'sudo cat /srv/software-factory/secrets/harness_session_key'
```
```bash
ssh bonjorno@192.168.1.58 'sudo cat /srv/software-factory/secrets/totp_seal_key'
```

Copie cada saída para o cofre. Sem a `totp_seal_key`, o seu TOTP só volta com `sfos admin reset-totp`; sem a
`restic_password`, nenhum backup pode ser restaurado.

## 2. Criar a sua conta de dono (senha + TOTP)

No Mac, numa aba do terminal:

```bash
ssh -t bonjorno@192.168.1.58 'docker exec -it sfos-harness-api-1 /usr/local/bin/sfos admin create-owner'
```

Ele pede o usuário e a senha (duas vezes, sem mostrar). No fim mostra **uma única vez** uma linha
`otpauth://...`: cadastre no seu app autenticador (1Password, Authy, Google Authenticator: "inserir chave
manualmente" ou gerar o QR a partir do link). Não mande essa linha para ninguém, nem para o Claude.

## 3. Abrir o painel no Mac

O painel responde em `https://sfos.home.arpa` só na rede de casa. O Mac precisa saber esse nome:

```bash
echo '192.168.1.58 sfos.home.arpa' | sudo tee -a /etc/hosts
```

Abra `https://sfos.home.arpa`. O navegador vai avisar que o certificado não é confiável (é o certificado
interno do Caddy): aceite para esse endereço. Entre com usuário, senha e o código do autenticador.

Depois, em **Conexões**, faça o login das três contas do Claude Enterprise (Implementação A, Implementação B,
Revisão) e confira que cada uma fica "Conectada" com o e-mail e o plano certos. No console do Enterprise:
teto de gasto por assento, Fable ligado só no assento de Revisão, treino desligado.

## 4. Cloudflare (Fase 05: acesso de fora de casa)

Precisa de: um domínio seu já com o DNS no Cloudflare (decisão **D-03**). Nada é aberto no roteador: o túnel
sai do servidor para o Cloudflare.

1. **Zero Trust → Networks → Tunnels → Create a tunnel** (tipo *Cloudflared*), nome `sfos`. Na tela de
   instalação, copie só o **token** (a parte longa depois de `--token`). Não instale nada no servidor: a
   fábrica já tem o `cloudflared` em container.
2. No mesmo túnel, **Public hostnames**:
   - `panel.<seu-domínio>` → tipo **HTTP** → URL `172.30.20.2:8080`
   - `chat.<seu-domínio>` → tipo **HTTP** → URL `172.30.20.2:8080`
3. **Zero Trust → Access → Applications → Add → Self-hosted**: os dois nomes acima, política **Allow** só com o
   seu e-mail, login com MFA. Anote o **Application Audience (AUD) Tag** e o seu **team domain**
   (`<time>.cloudflareaccess.com`).
4. Grave o token no servidor (cole o token e aperte Enter; ele não aparece):

```bash
ssh -t bonjorno@192.168.1.58 'read -rs -p "token: " T && printf %s "$T" | sudo install -m 400 -o 65532 -g 65532 /dev/stdin /srv/software-factory/secrets/cloudflared_token && echo gravado'
```

5. Me mande (não são segredos): o domínio, o team domain, o AUD e o(s) e-mail(s) liberados. Eu preencho o
   `.env`, subo o `cloudflared` e testo que quem não está logado no Access é barrado.

## 5. Teste de queda de luz

Tire o servidor da tomada, espere 10 s, religue. Ele tem de ligar sozinho e todos os serviços voltarem.
Me avise e eu confiro. Se não ligar sozinho: BIOS → *Advanced → APM Configuration → Restore AC Power Loss =
Power On*. Aproveite e ligue o *SVM Mode*.

## 6. Disco de backup (Fase 14, D-05)

O backup criptografado (restic) precisa de um disco **fora** do SSD principal, montado em `/mnt/sfos-backup`.
Quando tiver o disco, me avise: eu formato, monto e rodo `backup-init`, `backup` e uma restauração de teste.

## 7. Reserva de espaço

Os ~228 GiB livres do LVM viraram o volume `models` (224 GB, ext4) em `/srv/software-factory/models`, montado
no boot. Hoje tem 34 GB usados (Qwen4 Q4_K_M + projetor de visão + rascunho MTP) e 190 GB livres.

## 8. O que ainda é desenvolvimento (não é passo seu)

A fábrica ainda não executa tarefas de ponta a ponta: no código, `sfos inference-adapter`, `sfos worker` e
`sfos executor` saem com "not implemented". Faltam: o executor das tarefas com cópia do candidato (D-20), a
implementação nas contas A e B com roteamento por faixa (D-25), o adaptador OpenAI para o Qwen (que liga o
modelo local à fábrica e ao Open WebUI) e os runners do Gemini e do Codex. É o próximo bloco de trabalho no Mac.
