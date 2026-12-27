# VERITAS

**Organização de informações para a defesa criminal**

Protótipo acadêmico de aplicação web desenvolvido em PHP puro, destinado à organização de casos criminais simulados, pessoas, locais, acontecimentos, evidências e arquivos.

> **Status:** em desenvolvimento — atualização de 26/12/2026.
> O sistema utiliza exclusivamente dados fictícios ou simulados. Não insira informações de casos ou pessoas reais.

## Sobre o projeto

O VERITAS busca centralizar registros de um caso e facilitar sua consulta cronológica. A proposta inclui uma linha do tempo integrada e a sinalização de possíveis conflitos cadastrais por regras explícitas.

O protótipo não realiza análise jurídica, não determina culpa ou inocência, não verifica a autenticidade das evidências e não substitui a atuação do advogado. Não há integração com tribunais nem recursos de inteligência artificial no escopo atual.

## Funcionalidades e progresso

### Implementadas e testadas localmente pelo desenvolvedor

- [x] Cadastro de usuários, login e logout.
- [x] Cadastro e consulta de casos próprios.
- [x] Cadastro de pessoas e locais relacionados a casos.
- [x] Cadastro de acontecimentos e evidências.
- [x] Upload de arquivos PDF, JPG e PNG para armazenamento local externo à pasta pública.
- [x] Linha do tempo de acontecimentos.
- [x] Visualização de PDFs e imagens em modal ampliado, sem sair da página de evidências.
- [x] Fechamento do modal pelo botão Fechar e pela tecla Esc.
- [x] Redirecionamento após cadastro de evidências (Post/Redirect/Get), validado contra duplicação por atualização da página.

### Implementadas, com validações adicionais pendentes

- Controle de sessão e verificação de propriedade do caso.
- Controller de visualização de arquivos, com consulta de autorização e validação de MIME e caminho de armazenamento.
- Consultas preparadas com PDO, hash de senhas e validações no servidor.
- Tratamento de erros e limites de upload (a revisar).

### Próximas etapas

- [ ] Testar a autorização dos arquivos e o isolamento entre usuários.
- [ ] Avaliar prevenção de envios repetidos por múltiplos cliques.
- [ ] Implementar download dedicado com o nome original do arquivo.
- [ ] Associar pessoas aos acontecimentos e às evidências.
- [ ] Integrar acontecimentos e evidências na linha do tempo.
- [ ] Implementar regras explicáveis de alerta e revisão de alertas.
- [ ] Ampliar pesquisa e filtros.
- [ ] Implementar auditoria e relatório resumido do caso.
- [ ] Evoluir a arquitetura MVC, revisar a segurança e executar testes integrados.
- [ ] Atualizar a documentação acadêmica conforme a implementação final.

## Tecnologias

| Tecnologia | Utilização |
| --- | --- |
| PHP | Processamento das requisições e regras da aplicação |
| MariaDB / MySQL | Banco de dados relacional (MariaDB 10.4.32 no dump de desenvolvimento) |
| PDO | Conexão com o banco e consultas preparadas |
| HTML5, CSS3 e JavaScript | Interface, formulários, responsividade e modal de arquivos |
| XAMPP / Apache | Ambiente de desenvolvimento local |
| MySQL Workbench | Administração do banco de dados |
| VS Code | Desenvolvimento |
| Git e GitHub | Controle de versão |

A arquitetura está evoluindo para MVC própria. Parte do processamento ainda reside nas views; a separação de responsabilidades está em desenvolvimento.

## Estrutura do projeto

```text
veritas/
├── assets/
│   └── css/
│       └── style.css
├── config/
│   ├── conexao.php
│   └── configuracoes_locais.example.php
├── controllers/
│   └── ArquivoController.php
├── views/
│   ├── acontecimentos.php
│   ├── cadastro.php
│   ├── caso.php
│   ├── casos.php
│   ├── evidencias.php
│   ├── home.php
│   ├── layout.php
│   ├── linha_tempo.php
│   ├── locais.php
│   ├── login.php
│   ├── painel.php
│   └── pessoas.php
├── .gitignore
├── index.php
└── README.md
```

O arquivo `config/configuracoes_locais.php` deve existir apenas no ambiente local, criado a partir do modelo versionado.

## Como executar localmente

### Requisitos

- PHP 8.x, com as extensões PDO MySQL e Fileinfo habilitadas.
- Apache e MariaDB/MySQL (por exemplo, XAMPP).
- Banco `veritas` com a estrutura de tabelas compatível com o projeto.
- Navegador atualizado.

### Configuração no Windows

1. Clone o repositório para a pasta `htdocs` do XAMPP:

   ```bash
   cd C:/xampp/htdocs
   git clone https://github.com/cauanbrofc/projeto-veritas-defesa-criminal.git veritas
   ```

   Use uma pasta livre; não execute o clone sobre uma instalação existente.

2. Inicie Apache e MySQL no XAMPP.
3. Crie o banco `veritas` e importe uma estrutura SQL compatível. O ZIP de desenvolvimento não inclui um script de criação do banco; a publicação de um schema sem dados é uma etapa pendente. Sem esse schema ou um backup local compatível, não é possível executar todos os módulos em uma instalação nova.
4. Confira `config/conexao.php` e ajuste as configurações locais do banco, se necessário. Não publique senhas ou credenciais reais.
5. Copie `config/configuracoes_locais.example.php` para `config/configuracoes_locais.php` e ajuste a constante `PASTA_ARMAZENAMENTO_EVIDENCIAS` para uma pasta fora do diretório público. Exemplo: `C:/xampp/veritas_storage/evidencias/`. Garanta que o PHP tenha permissão de leitura e escrita.
6. Acesse `http://localhost/veritas/`, crie uma conta de teste e cadastre um caso simulado.

O limite efetivo de upload depende também das configurações de PHP e Apache. O limite configurado na aplicação ainda será reavaliado.

## Fluxo de visualização de arquivos

```mermaid
flowchart TD
    A[Selecionar evidência] --> B[Abrir modal]
    B --> C[Solicitar arquivo ao PHP]
    C --> D{Usuário autorizado?}
    D -- Não --> E[Negar acesso]
    D -- Sim --> F[Validar arquivo armazenado]
    F --> G[Enviar PDF ou imagem ao navegador]
    G --> H[Visualizar e fechar modal]
```

Os arquivos são mantidos no armazenamento local; o banco registra metadados e caminhos. O acesso passa pelo controller, sem expor diretamente o diretório de armazenamento. A validação funcional da visualização já foi realizada; os testes negativos de autorização ainda estão pendentes.

## Testes e segurança

A atualização de 26/12/2026 inclui testes manuais de cadastro, upload, abertura de imagem e PDF, fechamento do modal e redirecionamento PRG. O teste de atualização da página três vezes após um cadastro confirmou a ausência de novos registros duplicados nesse cenário. Isso não elimina todas as formas possíveis de duplicação.

O projeto adota medidas iniciais de segurança, mas ainda não passou por uma avaliação completa e não está pronto para uso com dados reais ou implantação em produção.

Não versione dumps com registros de usuários, arquivos anexados, senhas, configurações privadas ou backups locais. Mantenha cópias do banco e dos arquivos em armazenamento privado.

## Identidade visual

Interface inspirada em um dossiê jurídico contemporâneo, com tons de vinho, azul-petróleo e marfim, tipografia editorial, cartões de registros e organização modular.

## Autor

Cauan Jesus — estudante de Engenharia de Software.

Projeto acadêmico em desenvolvimento para Trabalho de Conclusão de Curso (TCC).
