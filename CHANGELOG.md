# Histórico de alterações — Catálogo de seleção

O repositório não utiliza tags de distribuição. Use o histórico Git da branch estável correspondente ao Moodle como referência detalhada.

## Busca por tags e simplificação de filtros — 18/12/2026

- A busca agora localiza cursos por título, resumo e tags oficiais de curso do Moodle.
- Removido o filtro, o parâmetro e o mapeamento de metadado de nível; a interface mantém somente busca e categoria.
- A consulta de tags utiliza `tag_instance` e `tag` com parâmetros vinculados, sem alterar tags, cursos ou dados do catálogo público original.

## Fundação independente para Moodle 5.1 — 18/12/2026

- Criado o componente independente `local_catalogoselecao`, derivado do estado homologado `02f25bb` do `local_catalogo_publico` para Moodle 5.1.
- Renomeados componente, namespaces, tabelas, URLs, configurações, arquivos de idioma e definição Behat para eliminar colisões com `local_catalogo_publico`.
- O catálogo público original, seu repositório, sua instalação e seus dados permanecem inalterados.
- Versão inicial do novo componente: `2026121800`, release `0.1.0`.

## Consolidação documental — 16/12/2026

- Documentadas as linhas `MOODLE_405_STABLE` e `MOODLE_501_STABLE`.
- Registrados os recursos recentes de filtro de categorias e controle da ementa.

## Controle de ementa por curso — 17/12/2026

- O padrão global de ementa passou a aceitar substituição por curso: herdar a configuração geral, exibir ou ocultar.
- A preferência é armazenada pelo plugin e administrada na navegação de configurações do curso por usuários com a capacidade nativa `moodle/course:update`.
- A mudança não altera o core do Moodle e não altera o conteúdo ou a visibilidade do curso; ela afeta somente a seção de ementa da página pública de detalhes.

## Moodle 5.1 — `MOODLE_501_STABLE`

- Versão `2026121602`, release `0.1.0`.
- Filtro de categoria hierárquico com grupos nativos, opção de filtrar cada categoria-pai e identação visual das subcategorias.
- Configuração administrativa para exibir ou ocultar a ementa na página de detalhes, sem alterar o conteúdo do curso.

## Moodle 4.5 — `MOODLE_405_STABLE`

- Versão `2026121602`, release `0.1.0`.
- Equivalência funcional do filtro hierárquico e do controle de ementa para a API do Moodle 4.5.

## Validação mais recente

Em 16/12/2026, no Moodle 5.1, foram confirmados: apresentação hierárquica das categorias, persistência do filtro, abertura da página de detalhes e comportamento esperado da ementa conforme a configuração administrativa. As verificações focalizadas não substituem o roteiro operacional de implantação com backup e reversão.
