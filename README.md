# Catálogo de seleção

Componente Moodle independente `local_catalogoselecao`, iniciado em 18/12/2026 a partir da última versão estável e homologada do `local_catalogo_publico` para Moodle 5.1 (commit de origem `02f25bb`).

Ele possui seu próprio repositório, diretório de instalação, componente, namespaces, tabelas e configurações. Portanto, pode coexistir com `local_catalogo_publico` sem compartilhar dados ou alterar seu funcionamento.

## Compatibilidade

| Moodle | Branch recomendada | Versão inicial |
| --- | --- | --- |
| 5.1.x | `MOODLE_501_STABLE` | `2026121800` |

## Instalação de desenvolvimento

1. Mantenha o catálogo público original em `local/catalogo_publico` sem modificá-lo.
2. Instale este componente exclusivamente em `local/catalogoselecao`.
3. Na raiz do Moodle, execute:

   ```sh
   php admin/cli/upgrade.php --non-interactive
   php admin/cli/purge_caches.php
   ```

4. Acesse **Administração do site → Plugins → Plugins locais → Catálogo de seleção** para suas configurações próprias.

## Diretriz do projeto

`catalogoselecao` é uma nova linha de desenvolvimento, não uma branch do catálogo público. Recursos futuros devem ser implementados e testados neste repositório sem alterar o código, os dados ou as branches do projeto de origem.

## Base funcional inicial

A fundação preserva, para fins de evolução, os recursos herdados da base 5.1: catálogo público, busca, filtro hierárquico de categoria, página de detalhes, favoritos e controle de ementa por curso. A busca também considera as tags oficiais de cada curso. O filtro de nível foi removido intencionalmente desta linha.

Consulte [CHANGELOG.md](CHANGELOG.md) para a rastreabilidade da origem e das próximas alterações.
