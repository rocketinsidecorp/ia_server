# Passagem de bastão

## Estado

Código e documentação completos. **Nada foi construído, implantado ou testado.**

- Pasta entregue: `/Users/bonjorno/ia_server/lp-resultados/rocket/sonnet/`
- Destino sugerido no servidor: `~/projects/rocket-inside-lp`
- Projeto Compose: `rocket-inside-lp`; serviço `web`; contêiner esperado `rocket-inside-lp-web-1`
- Imagem: `rocket-inside-lp:1.0.0`; volume: `rocket-inside-lp_contact-data`
- URL prevista: `http://192.168.1.58:8090`

## Decisões técnicas

- Apache com mod_php: uma única imagem oficial, sem pacotes extras.
- Porta interna 8080 e usuário `www-data`, para não precisar de root nem capabilities.
- Porta externa 8090 porque a 8088 está ocupada.
- Sessão PHP em `/tmp` (tmpfs): um reinício invalida tokens abertos; o formulário recebe um novo e pede reenvio.
- Telefone e empresa são opcionais; os demais campos são obrigatórios.
- Dois limites por IP: 30 tentativas e 5 envios aceitos a cada 10 minutos.
- Acordeão com `<details>`: acessível e funciona sem JavaScript.
- Fontes do sistema (nenhuma fonte externa); a pilha usa Inter apenas se já estiver instalada no visitante.

## Primeiro passo

```bash
docker compose up -d --build
docker compose run --rm --no-deps -v "$PWD/tests:/tests:ro" web php /tests/unit.php
sh tests/smoke.sh
```

## Problemas conhecidos

- Sem HTTPS.
- Após reiniciar o servidor, a publicação em IP específico pode falhar se a rede subir depois do Docker.
- Não há painel para ler os contatos (use `bin/contacts.php`) nem aviso por e-mail.
- Política de Privacidade sem revisão jurídica.

## Melhorias sugeridas

HTTPS com proxy interno; notificação de novos contatos; política de retenção automática; backup agendado; testes de navegador; fonte própria hospedada localmente; imagem base fixada por digest.
