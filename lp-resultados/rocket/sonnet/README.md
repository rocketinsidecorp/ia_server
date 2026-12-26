# Rocket Inside — landing page

Landing page corporativa em pt-BR da Rocket Inside (engenharia de software, IA, automação e transformação digital), com formulário de contato em PHP e SQLite, empacotada em Docker.

> Estado atual: código escrito e revisado por leitura. **Ainda não foi construído, executado nem testado** (ver `TEST_REPORT.md`).

## Tecnologias

PHP 8.3 (imagem `php:8.3-apache-bookworm`), Apache, SQLite (PDO), HTML5, CSS3, JavaScript sem frameworks, Docker e Docker Compose. Não há dependências de Composer, npm, CDN ou fontes externas.

## Arquitetura

```
public/       raiz web (única pasta exposta): páginas, contact.php, health.php, assets
src/          regras: conteúdo, segurança, banco, limite de envios, validação, contato
templates/    cabeçalho, rodapé e seções
bin/          utilitários de linha de comando (listar contatos, backup)
docker/       php.ini, configuração do Apache e deploy.sh
tests/        unit.php e smoke.sh
storage/      reservado; no contêiner é o volume com o banco
```

Fluxo do formulário: `contact.php` confere método, tamanho, origem e token CSRF; `ContactService` aplica limite de tentativas, honeypot, validação, limite de envios e grava com consulta preparada. Sem JavaScript, o envio funciona por POST e redirecionamento.

## Instalação e implantação

Requisitos no servidor: Docker com Compose v2. PHP no host não é necessário.

```bash
# copie esta pasta para o servidor, por exemplo ~/projects/rocket-inside-lp
cd ~/projects/rocket-inside-lp
docker compose up -d --build
```

Os padrões publicam em `192.168.1.58:8090`. Para outro endereço ou porta, copie `.env.example` para `.env` e edite. Como alternativa, `sh docker/deploy.sh` detecta o IP privado e uma porta livre, cria o `.env` (somente se não existir) e sobe o projeto.

Se `~/projects/rocket-inside-lp` já tiver outro projeto, use uma pasta nova.

## Acesso na rede local

`http://192.168.1.58:8090`

A porta é publicada apenas no IP privado, então `http://localhost:8090` no próprio servidor **não** responde. Não configure redirecionamento de porta nem túneis. Observação: o Docker cria suas próprias regras de iptables, e portas publicadas podem não respeitar regras do UFW.

## Comandos

| Ação | Comando |
|---|---|
| Iniciar | `docker compose up -d` |
| Parar | `docker compose stop` |
| Reiniciar | `docker compose restart` |
| Logs | `docker compose logs -f web` |
| Reconstruir | `docker compose up -d --build` |
| Estado e saúde | `docker compose ps` |
| Remover contêiner (mantém dados) | `docker compose down` |

**Atenção:** `docker compose down -v` apaga o volume e todos os contatos.

## Banco de dados

- Caminho no contêiner: `/var/www/app/storage/contacts.sqlite` (fora da raiz web).
- Volume: `rocket-inside-lp_contact-data`.
- O mesmo volume guarda `app.key`, usado para gerar o código do IP.

Consultar os contatos:

```bash
docker compose exec web php /var/www/app/bin/contacts.php list
docker compose exec web php /var/www/app/bin/contacts.php delete pessoa@exemplo.com
```

## Backup e restauração

```bash
mkdir -p backups
docker compose exec -T web php /var/www/app/bin/backup.php > "backups/contacts-$(date +%F-%H%M).sqlite"
```

Restaurar (substitui o banco atual):

```bash
docker compose stop web
docker compose run --rm --no-deps -v "$PWD/backups:/backups:ro" web sh -c \
  'rm -f storage/contacts.sqlite-wal storage/contacts.sqlite-shm && cp /backups/ARQUIVO.sqlite storage/contacts.sqlite'
docker compose start web
```

## Testes

```bash
# unitários (validação, CSRF, limite, persistência em banco temporário)
docker compose run --rm --no-deps -v "$PWD/tests:/tests:ro" web php /tests/unit.php

# ponta a ponta, com o contêiner no ar (usa curl no host)
sh tests/smoke.sh
```

O `smoke.sh` reinicia o contêiner uma vez e apaga apenas o registro que ele mesmo criou. Cada execução conta como um envio no limite (5 a cada 10 minutos por IP).

## Segurança

- Apache roda como `www-data`; sistema de arquivos somente leitura, sem capabilities e com `no-new-privileges`.
- CSP sem código inline, além de `nosniff`, `X-Frame-Options` e `Referrer-Policy`.
- CSRF por sessão, checagem de `Origin`, honeypot (`ri_hp`), limite de envios, consultas preparadas e escape de saída.
- Erros não são exibidos ao visitante; vão para os logs, sem dados pessoais nos eventos da aplicação. O log de acesso do Apache registra IPs.
- O site usa **HTTP**, sem TLS: os dados trafegam sem criptografia na rede local. Antes de expor à internet, coloque um proxy com HTTPS e revise o limite por IP.

## Solução de problemas

| Sintoma | O que fazer |
|---|---|
| `cannot assign requested address` | O IP do servidor mudou. Ajuste `BIND_ADDRESS` no `.env` (`ip -4 addr`). |
| `port is already allocated` | Troque `HOST_PORT` no `.env`. |
| Contêiner não sobe após reiniciar o servidor | A rede pode ter subido depois do Docker. Rode `docker compose up -d` e fixe o IP no roteador. |
| `unhealthy` | `docker compose logs web` e confira permissões do volume. |
| Outro dispositivo não acessa | Confira se está na mesma rede, sem isolamento de clientes no Wi-Fi, e o firewall (não altere regras sem autorização). |
| "Muitas tentativas" | Aguarde 10 minutos ou ajuste `RATE_LIMIT_*`. |
| Alterou código e nada mudou | A imagem é imutável: `docker compose up -d --build`. |
