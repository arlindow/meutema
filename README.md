# Meu Tema (`theme_meutema`)

Tema filho do **Boost** para Moodle com cabeçalho e rodapé personalizados, suporte a logotipo configurável e estilos SCSS próprios.

## Requisitos

- **Moodle:** 4.5 ou superior (`2024100700`)
- **Dependência:** tema `theme_boost` (`2024100700`)

## Recursos

- Herança completa do tema **Boost** (com carregamento do preset padrão `default.scss` e customizações em `scss/post.scss`).
- **Cabeçalho personalizado** (`navbar`) com logotipo e texto institucional/slogan configurável.
- **Rodapé personalizado** (`footer`) com logotipo, informações institucionais e dados de contato.
- Painel de configurações no administrador do Moodle com limpeza automática de cache ao salvar.
- Upload seguro de logotipo restrito aos formatos `.png`, `.jpg`, `.jpeg` e `.webp`.

## Estrutura do projeto

```text
meutema/
├── classes/
│   └── output/
│       └── core_renderer.php        # Extensão do core_renderer do Boost (custom_theme_data)
├── lang/
│   ├── en/
│   │   └── theme_meutema.php        # Strings de idioma (en)
│   └── pt_br/
│       └── theme_meutema.php        # Strings de idioma (pt_br)
├── scss/
│   └── post.scss                    # Estilos personalizados do cabeçalho e rodapé
├── templates/
│   └── theme_boost/
│       ├── footer.mustache          # Template customizado do rodapé
│       └── navbar.mustache          # Template customizado da barra de navegação
├── config.php                       # Configurações principais do tema
├── lib.php                          # Carregamento do SCSS e entrega do arquivo de logotipo
├── settings.php                     # Configurações administrativas do tema
└── version.php                      # Metadados e requisitos de versão do plugin
```

## Instalação

1. Clone ou copie este repositório para o diretório de temas da sua instalação Moodle com o nome `meutema`:
   ```bash
   git clone https://github.com/SEU_USUARIO/SEU_REPO.git /caminho/para/moodle/theme/meutema
   ```
2. Acesse o Moodle como administrador e vá em **Administração do site > Notificações** para concluir a instalação do plugin.
3. Ative o tema em **Administração do site > Aparência > Temas > Seletor de temas**.

## Configuração

Após a instalação, acesse **Administração do site > Aparência > Temas > Configurações do Meu Tema** para ajustar:

| Configuração | Chave | Descrição |
| --- | --- | --- |
| **Logotipo** | `theme_meutema/logo` | Imagem exibida no cabeçalho e no rodapé (`.png`, `.jpg`, `.jpeg`, `.webp`). |
| **Informação do cabeçalho** | `theme_meutema/headerinfo` | Texto curto exibido ao lado do logotipo no topo. |
| **Informações do rodapé** | `theme_meutema/footerinfo` | Texto institucional, endereço ou descrição exibidos no rodapé. |
| **Contato do rodapé** | `theme_meutema/footercontact` | E-mail ou telefone de suporte exibidos no rodapé. |

## Personalização

- **Estilos:** edite `scss/post.scss` e limpe os caches de tema no Moodle (**Administração do site > Desenvolvimento > Limpar caches**).
- **Templates:** ajuste `templates/theme_boost/navbar.mustache` e `templates/theme_boost/footer.mustache`.

## Versionamento e releases

Este projeto segue o **Versionamento Semântico (SemVer)** no formato `vMAJOR.MINOR.PATCH`:

- **PATCH (`v1.0.1`):** correções de bugs, ajustes de estilo/lint (`phpcs`, `mustache`), CI ou documentação, sem novas funcionalidades.
- **MINOR (`v1.1.0`):** adição de novas funcionalidades mantendo compatibilidade com a versão anterior.
- **MAJOR (`v2.0.0`):** mudanças incompatíveis com versões anteriores (*breaking changes*).

Evite mover ou sobrescrever tags já publicadas.

### Como publicar uma nova versão

1. Atualize os metadados em `version.php` mantendo o plugin sincronizado com a tag:
   ```php
   $plugin->version = 2026122800; // Formato YYYYMMDDXX (sempre maior que a versão anterior).
   $plugin->release = '1.0.1';    // Mesma versão da tag, sem o prefixo "v".
   ```
2. Faça o commit na branch `main`:
   ```bash
   git add version.php
   git commit -m "chore(release): bump version to 1.0.1"
   ```
3. Crie a tag anotada e envie para o repositório remoto:
   ```bash
   git tag -a v1.0.1 -m "Release v1.0.1"
   git push origin main
   git push origin v1.0.1
   ```

## Licença

Distribuído sob a licença **GNU GPL v3 ou posterior** (`http://www.gnu.org/copyleft/gpl.html`).

Copyright © 2026 Arlindo Wilson.
