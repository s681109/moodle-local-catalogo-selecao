# Instalação em produção — Moodle 5.1

Este guia instala a distribuição integrada formada por `theme_moocuems`,
`local_catalogoselecao` e `block_catalogoselecao` em uma instância de produção
do Moodle 5.1. Os três componentes devem ser obtidos da branch
`MOODLE_501_STABLE` de seus respectivos repositórios.

## 1. Escopo e ordem obrigatória

Instale e configure os componentes nesta ordem:

1. tema `moocuems`;
2. plugin local `catalogoselecao`;
3. bloco `catalogoselecao`.

O bloco depende do plugin local. O tema pode ser instalado isoladamente, mas
deve ser ativado antes da validação final para disponibilizar a apresentação
integrada do catálogo e de seus detalhes.

| Componente | Repositório | Diretório sob `$CFG->dirroot` |
| --- | --- | --- |
| Tema Moocuems | `s681109/moodle-theme-moocuems` | `theme/moocuems` |
| Catálogo de seleção | `s681109/moodle-local-catalogo-selecao` | `local/catalogoselecao` |
| Vitrine do catálogo de seleção | `s681109/moodle-block-catalogo-selecao` | `blocks/catalogoselecao` |

Não misture estes componentes com os legados `catalogo_publico` ou
`block_catalogo_publico` na mesma posição funcional da página inicial. Antes
da implantação, valide em homologação a coexistência de quaisquer plugins
legados que precisem permanecer instalados.

## 2. Pré-requisitos e preparação

1. Confirme que o Moodle está na linha 5.1, atualizado com as correções de
   segurança aplicáveis, e que o servidor atende aos requisitos oficiais dessa
   versão de Moodle para PHP, banco de dados e extensões.
2. Faça o procedimento primeiro em uma cópia de homologação equivalente à
   produção, usando uma cópia anonimizada ou autorizada da base de dados.
3. Programe uma janela de manutenção. Faça backup consistente de:
   - banco de dados do Moodle;
   - diretório `moodledata`;
   - diretório de código do Moodle, incluindo `theme/`, `local/` e `blocks/`;
   - configuração do servidor web, PHP e tarefas agendadas, quando aplicável.
4. Registre o commit ou a tag efetivamente implantada de cada repositório. Em
   instalações novas, use somente a branch `MOODLE_501_STABLE`; para maior
   reprodutibilidade, registre também o hash do commit liberado internamente.
5. Garanta que o usuário do serviço web possa ler os arquivos dos plugins. Não
   conceda permissão de escrita no código ao processo web como solução para
   problemas de instalação.

Ative a manutenção antes de alterar o código. Em uma instalação Linux típica:

```bash
sudo -u www-data /usr/bin/php /var/www/moodle/admin/cli/maintenance.php --enable
```

Substitua os caminhos e o usuário do exemplo pelos da sua infraestrutura.
Em servidores Windows, execute os mesmos scripts CLI com o executável PHP e o
diretório da instalação correspondentes.

## 3. Obtenção do código

Baixe os três repositórios da branch correta em uma área temporária ou use os
pacotes de release aprovados pela equipe. Não execute `git pull` diretamente
em uma árvore de código de produção que não seja administrada como clone Git.

```bash
git clone --branch MOODLE_501_STABLE --single-branch \
  https://github.com/s681109/moodle-theme-moocuems.git moocuems
git clone --branch MOODLE_501_STABLE --single-branch \
  https://github.com/s681109/moodle-local-catalogo-selecao.git catalogoselecao
git clone --branch MOODLE_501_STABLE --single-branch \
  https://github.com/s681109/moodle-block-catalogo-selecao.git block-catalogoselecao
```

Verifique que cada diretório contém o respectivo `version.php` e que o nome do
diretório de destino será exatamente o indicado na tabela da seção 1.

## 4. Instalação do tema Moocuems

1. Copie o conteúdo do repositório do tema para
   `$CFG->dirroot/theme/moocuems`.
2. Execute a atualização do Moodle:

   ```bash
   sudo -u www-data /usr/bin/php /var/www/moodle/admin/cli/upgrade.php --non-interactive
   sudo -u www-data /usr/bin/php /var/www/moodle/admin/cli/purge_caches.php
   ```

   Alternativamente, acesse **Administração do site → Notificações** como
   administrador e conclua a atualização proposta. Em produção, prefira o
   CLI por permitir registro e execução não interativa.
3. Ative o tema em **Administração do site → Aparência → Temas → Seletor de
   temas**. Mantenha um tema padrão funcional disponível como contingência.
4. Em **Administração do site → Aparência → Temas → Moocuems**, configure,
   conforme o projeto institucional:
   - identidade visual, logotipos e cores;
   - navegação e o link do catálogo, apontando para
     `/local/catalogoselecao/index.php`;
   - página inicial, rodapé e a faixa de copyright;
   - textos, imagens e opções de acesso/login que serão usados pela instância.
5. Abra uma página interna e uma página de login em janela anônima para
   confirmar que o tema, os menus e o fluxo de autenticação continuam
   acessíveis.

## 5. Instalação do Catálogo de seleção

1. Copie o conteúdo do repositório para
   `$CFG->dirroot/local/catalogoselecao`.
2. Execute novamente o upgrade e a limpeza de caches:

   ```bash
   sudo -u www-data /usr/bin/php /var/www/moodle/admin/cli/upgrade.php --non-interactive
   sudo -u www-data /usr/bin/php /var/www/moodle/admin/cli/purge_caches.php
   ```

3. Acesse **Administração do site → Plugins → Plugins locais → Catálogo de
   seleção** e revise as configurações do catálogo. Ajuste títulos, rótulos,
   textos do destaque, comportamento da ementa e demais opções institucionais
   antes de liberar a página ao público.
4. Configure ou confirme no tema o item de navegação que aponta para
   `/local/catalogoselecao/index.php`. O texto do menu é administrado nas
   configurações do tema, não no bloco.
5. Valide a página pública do catálogo e uma página de detalhes de curso.
   Pesquise por título, resumo e por uma tag de curso previamente cadastrada.
   Confirme também a seleção hierárquica de categorias e a ação de limpar
   filtros.

### Preparação dos cursos e dos filtros de editais

Os botões de status usam dados nativos do curso e da autoinscrição. Para cada
curso que deva aparecer nos filtros, o gestor deve configurar:

- método de inscrição **Autoinscrição** quando o curso admitir inscrições;
- datas de início e término da autoinscrição, quando houver período definido;
- data de início e, principalmente, **data de término do curso**;
- categoria e tags adequadas para busca e classificação.

As regras atuais são mutuamente exclusivas:

- **Editais com inscrições abertas**: autoinscrição ativa no instante atual e
  término do curso ainda não atingido;
- **Editais em andamento**: curso iniciado e ainda não encerrado, mas fora da
  condição de inscrição aberta;
- **Editais encerrados**: data de término do curso atingida.

Assim, um curso não aparece simultaneamente em “inscrições abertas” e “em
andamento”. Cursos futuros, sem data de término ou sem dados suficientes
devem ser revisados pela gestão acadêmica antes da divulgação.

## 6. Instalação da Vitrine do catálogo de seleção

1. Copie o conteúdo do repositório para
   `$CFG->dirroot/blocks/catalogoselecao`.
2. Execute o upgrade e a limpeza de caches pela terceira vez:

   ```bash
   sudo -u www-data /usr/bin/php /var/www/moodle/admin/cli/upgrade.php --non-interactive
   sudo -u www-data /usr/bin/php /var/www/moodle/admin/cli/purge_caches.php
   ```

3. Abra a página inicial como administrador, ative o modo de edição e use
   **Adicionar um bloco → Vitrine do catálogo de seleção**.
4. Posicione o bloco na região definida para o catálogo na página inicial. No
   Moocuems, confirme visualmente que a vitrine ocupa a região esperada e que
   não há uma segunda vitrine legada apresentando conteúdo duplicado.
5. Pelo menu de ações do bloco, configure título, visibilidade, região e
   ordenação conforme a composição aprovada. O título pode ser alterado sem
   ocultar o bloco.
6. Desative a edição e teste a página como visitante e como usuário
   autenticado.

## 7. Validação de aceitação antes da abertura pública

Execute e registre, no mínimo, os seguintes testes em homologação e após a
implantação controlada:

1. Página inicial, catálogo e página de detalhes retornam normalmente para
   visitante e usuário autenticado.
2. O menu “Catálogo” abre `/local/catalogoselecao/index.php`.
3. Busca por nome, resumo e tag encontra os cursos esperados.
4. Categoria pai, subcategoria e limpeza de filtros retornam resultados
   coerentes.
5. Os três filtros de editais são testados com cursos de massa controlada:
   inscrição aberta, curso em andamento com inscrição fechada e curso com
   término alcançado.
6. A página de detalhes respeita a configuração global e a configuração por
   curso da ementa, quando essas opções forem usadas.
7. A vitrine pode ser adicionada, reposicionada, ocultada e removida por um
   administrador autorizado; blocos nativos do Moodle continuam disponíveis.
8. Login, criação de conta, recuperação de senha, menus de usuário, rodapé e
   páginas internas do tema são verificados em navegador de desktop e em uma
   largura móvel representativa.
9. Verifique **Administração do site → Servidor → Ambiente** e os relatórios
   de erros. Corrija qualquer alerta novo antes da abertura pública.

Execute também o cron normal do Moodle e confirme que ele termina sem erro:

```bash
sudo -u www-data /usr/bin/php /var/www/moodle/admin/cli/cron.php
```

O cron deve continuar agendado pelo mecanismo operacional da instituição; ele
não deve depender de acessos manuais ao navegador.

## 8. Liberação e contingência

Depois da validação, desative a manutenção e faça uma última limpeza de cache:

```bash
sudo -u www-data /usr/bin/php /var/www/moodle/admin/cli/purge_caches.php
sudo -u www-data /usr/bin/php /var/www/moodle/admin/cli/maintenance.php --disable
```

Mantenha os backups até a aceitação formal. Se for necessário reverter, restaure
de forma coordenada o banco de dados, `moodledata` e o código da mesma janela
de backup. Não remova pastas de plugins ou tabelas diretamente como mecanismo
de reversão.

Para desinstalar depois de uma implantação bem-sucedida, siga a administração
de plugins do Moodle: remova primeiro o bloco, depois o plugin local. Antes de
desinstalar o tema, mude a instância para outro tema funcional. Só então remova
o código, após confirmação do Moodle e backup válido.

## 9. Evidências de implantação

Arquive junto ao change record da instituição:

- data, responsável e janela de implantação;
- hashes dos três commits instalados;
- saída dos comandos de upgrade, cache e cron;
- checklist de validação preenchido;
- localização e identificação dos backups;
- decisão de liberação e eventual plano de reversão.

