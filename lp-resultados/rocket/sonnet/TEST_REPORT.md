# Relatório de testes

## Resumo

**Nenhum teste foi executado.** O ambiente de desenvolvimento tinha apenas leitura e escrita de arquivos, sem terminal, Docker, PHP ou navegador. A única verificação feita foi a revisão do código por leitura, que não substitui execução.

| Executados | Aprovados | Reprovados | Não executados |
|---|---|---|---|
| 0 | 0 | 0 | todos |

## Testes previstos

| Teste | Resultado esperado | Obtido | Como executar |
|---|---|---|---|
| Sintaxe PHP | sem erros | não executado | `smoke.sh` |
| Compose válido | sem erros | não executado | `docker compose config -q` |
| Build da imagem | sucesso | não executado | `docker compose build` |
| Subida e saúde | `healthy` | não executado | `smoke.sh` |
| Testes unitários | `Failed: 0` | não executado | ver README |
| Página inicial e privacidade | 200 | não executado | `smoke.sh` |
| CSS, JS e favicon | 200 | não executado | `smoke.sh` |
| Âncoras internas | todas resolvem | não executado | `smoke.sh` |
| Arquivos privados | 404 (403 para arquivos ocultos) | não executado | `smoke.sh` |
| GET em `contact.php` | 405 | não executado | `smoke.sh` |
| CSRF inválido | 403 | não executado | `smoke.sh` |
| Campos vazios e e-mail inválido | 422 | não executado | `smoke.sh` |
| Envio válido e gravação | 200 e 1 registro | não executado | `smoke.sh` |
| Persistência após reinício | 1 registro | não executado | `smoke.sh` |
| Logs da aplicação | evento `contact_saved` | não executado | `smoke.sh` |
| Consumo de recursos | medido | não executado | `smoke.sh` |
| Acesso de outro dispositivo pela LAN | página carrega | não executado | abrir `http://192.168.1.58:8090` |
| Resoluções, menu móvel, filtros, FAQ, console, overflow | sem falhas | não executado | manual no navegador |

## Limitações

- O `smoke.sh` acessa o IP da LAN a partir do próprio servidor; isso não comprova o acesso de outro dispositivo.
- Não há testes automatizados de interface.
