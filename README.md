<div align="center">

# VERITAS

### Organização de informações para a defesa criminal

**Organize os fatos. Visualize a defesa.**

Protótipo acadêmico de aplicação web para cadastro, organização e consulta de casos simulados.

![Status](https://img.shields.io/badge/status-em%20desenvolvimento-8B3A4A?style=for-the-badge)
![Projeto acadêmico](https://img.shields.io/badge/projeto-acad%C3%AAmico-1F4E5F?style=for-the-badge)
![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MariaDB / MySQL](https://img.shields.io/badge/MariaDB%20%2F%20MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)

**Última atualização do desenvolvimento: 26/12/2026**

[Sobre](#sobre-o-projeto) • [Funcionalidades](#estado-atual-do-desenvolvimento) • [Instalação](#como-executar-localmente) • [Histórico](#histórico-do-desenvolvimento) • [Projeto acadêmico](#projeto-acadêmico)

</div>

---

## Sobre o projeto

O **Projeto VERITAS** é um protótipo acadêmico de aplicação web desenvolvido para auxiliar a organização de informações relacionadas a casos simulados de defesa criminal.

A proposta é oferecer ao advogado um ambiente centralizado para registrar casos e organizar pessoas, locais, acontecimentos, evidências e informações cronológicas. O sistema foi pensado como uma ferramenta de apoio à organização da informação, sem substituir a análise jurídica realizada pelo profissional.

A proposta também prevê uma linha do tempo integrada e alertas explicáveis de possíveis conflitos cadastrais, produzidos a partir de regras explícitas, para revisão profissional. Esses alertas ainda não foram implementados.

> **Aviso:** o VERITAS utiliza dados fictícios ou simulados. Não insira informações reais de clientes, acusados, vítimas, testemunhas, processos ou documentos jurídicos.

## Objetivo acadêmico

Desenvolver e avaliar um protótipo web capaz de demonstrar recursos de:

- autenticação de usuários;
- controle de sessão;
- controle de acesso;
- persistência de dados;
- organização de casos;
- modelagem de informações jurídicas simuladas;
- cadastro de pessoas, locais, acontecimentos e evidências;
- armazenamento controlado de arquivos;
- organização visual e cronológica dos dados.

## Estado atual do desenvolvimento

### Funcionalidades desenvolvidas

- [x] Estrutura inicial do projeto PHP.
- [x] Identidade visual inspirada em um dossiê jurídico.
- [x] Conexão com o banco de dados por PDO.
- [x] Cadastro de usuário e validação de nome, e-mail e senha.
- [x] Verificação de e-mail duplicado.
- [x] Proteção de senha com `password_hash()`.
- [x] Login com `password_verify()`.
- [x] Criação e manutenção de sessão e logout.
- [x] Proteção das páginas internas.
- [x] Painel inicial do advogado.
- [x] Cadastro e listagem dos casos do usuário autenticado.
- [x] Status de caso: aberto, em revisão e arquivado.
- [x] Página de detalhes de um caso e verificação de propriedade.
- [x] Cadastro e listagem de pessoas e locais relacionados aos casos.
- [x] Cadastro e listagem de acontecimentos.
- [x] Linha do tempo de acontecimentos.
- [x] Cadastro e listagem de evidências.
- [x] Integração com a tabela `arquivos` para registro de metadados.
- [x] Configuração de pasta externa para armazenamento de arquivos.
- [x] Validação inicial de arquivos PDF, JPG e PNG.
- [x] Geração de nomes internos aleatórios para arquivos.
- [x] Upload e visualização de PDFs e imagens testados localmente.
- [x] Controller de arquivos com verificação de propriedade do caso.
- [x] Visualização de arquivos em modal HTML ampliado, com botão Fechar e tecla Esc.
- [x] Padrão Post/Redirect/Get (PRG) no cadastro de evidências.

A autorização negativa dos arquivos (tentativas de acesso por outra conta ou sem sessão) ainda precisa de testes específicos. A prevenção de duplicações por atualização da página foi validada; envios simultâneos ou cliques repetidos ainda serão avaliados.

### Próximas funcionalidades

- [ ] Testar o isolamento entre usuários e a autorização de acesso aos arquivos.
- [ ] Criar download dedicado com o nome original dos arquivos.
- [ ] Associar pessoas aos acontecimentos e às evidências.
- [ ] Construir a linha do tempo integrada.
- [ ] Implementar alertas explicáveis de possíveis conflitos.
- [ ] Implementar pesquisa e filtros.
- [ ] Implementar auditoria das ações realizadas.
- [ ] Implementar relatório resumido do caso.
- [ ] Evoluir a arquitetura MVC e revisar a segurança.
- [ ] Publicar um script SQL de estrutura, sem dados privados.
- [ ] Executar os testes funcionais completos e avaliar o protótipo.
- [ ] Atualizar definitivamente o MER e o DER.
- [ ] Finalizar a documentação do TCC.

## Fluxo atual do sistema

```mermaid
flowchart TD
    A[Início] --> B{Possui uma conta?}
    B -- Não --> C[Cadastro de usuário]
    B -- Sim --> D[Login]
    C --> D
    D --> E{Credenciais válidas?}
    E -- Não --> F[Mensagem de erro]
    F --> D
    E -- Sim --> G[Painel do advogado]
    G --> H[Meus casos]
    H --> I[Cadastro de caso]
    H --> J[Lista de casos]
    J --> K[Detalhes do caso]
    K --> L[Módulo de pessoas]
    K --> M[Módulo de locais]
    K --> N[Módulo de acontecimentos]
    K --> O[Módulo de evidências]
    O --> P[Upload controlado de arquivos]
    O --> S[Visualização em modal]
    S --> T[Controller de arquivos]
    K --> Q[Linha do tempo de acontecimentos]
    G --> R[Logout]
```

### Fluxo de visualização de arquivos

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

### Cadastro de evidência — padrão PRG

```mermaid
flowchart LR
    A[POST: enviar formulário] --> B[Salvar no banco]
    B --> C[HTTP 303: redirecionar]
    C --> D[GET: exibir listagem]
    D --> E[F5: atualizar listagem]
```

## Tecnologias utilizadas

| Tecnologia | Utilização |
| --- | --- |
| **PHP 8+** | Lógica da aplicação e processamento dos formulários |
| **MariaDB / MySQL** | Armazenamento relacional dos dados |
| **PDO** | Conexão entre PHP e banco, consultas preparadas e transações |
| **HTML5** | Estrutura das páginas e elemento dialog |
| **CSS3** | Identidade visual e responsividade |
| **JavaScript** | Controle de abertura e fechamento do modal |
| **XAMPP / Apache** | Execução local |
| **MySQL Workbench** | Criação e administração do banco de dados |
| **Visual Studio Code** | Desenvolvimento do código |
| **Git e GitHub** | Versionamento e armazenamento do projeto |

A arquitetura está evoluindo gradualmente para MVC própria; parte do processamento ainda reside nas views.

## Identidade visual

A interface utiliza uma linguagem visual inspirada em documentos e dossiês jurídicos, com:

- tons de vinho e azul-petróleo;
- fundos claros semelhantes a papel e marfim;
- tipografia com aparência editorial;
- cartões de informação;
- etiquetas técnicas;
- organização por módulos;
- destaque para status e identificação dos casos.

A identidade foi criada para manter uma aparência acadêmica, profissional e coerente com o contexto da defesa criminal.

| Vinho | Azul-petróleo | Marfim | Dourado |
| :---: | :---: | :---: | :---: |
| ![Vinho](https://img.shields.io/badge/%23792D3E-792D3E?style=flat-square) | ![Azul](https://img.shields.io/badge/%232D4D5B-2D4D5B?style=flat-square) | ![Marfim](https://img.shields.io/badge/%23F1EDE3-F1EDE3?style=flat-square&labelColor=F1EDE3) | ![Dourado](https://img.shields.io/badge/%23B48A4B-B48A4B?style=flat-square) |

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

> O arquivo `configuracoes_locais.php` é utilizado somente no ambiente local e não deve ser enviado ao GitHub. Apenas `configuracoes_locais.example.php` deve ser versionado.

## Como executar localmente

### Requisitos

- XAMPP com Apache e PHP 8.x;
- MariaDB ou MySQL em execução;
- extensões PDO MySQL e Fileinfo habilitadas;
- MySQL Workbench ou phpMyAdmin;
- navegador atualizado.

### 1. Colocar o projeto no XAMPP

Copie ou clone o projeto para uma pasta livre:

```text
C:\xampp\htdocs\veritas
```

```bash
cd C:/xampp/htdocs
git clone https://github.com/cauanbrofc/projeto-veritas-defesa-criminal.git veritas
```

Não execute o clone sobre uma instalação existente.

### 2. Iniciar o ambiente

Abra o XAMPP e inicie **Apache** e o serviço de banco de dados, caso utilize o MariaDB do XAMPP.

### 3. Criar o banco de dados

O banco utilizado pela aplicação é `veritas`. É necessário importar uma estrutura SQL compatível com o código atual.

**Limitação:** o repositório ainda não contém o script SQL de criação das tabelas. A publicação de um schema sem dados privados permanece pendente. Sem uma estrutura compatível, não é possível executar todos os módulos em uma instalação nova.

### 4. Conferir a conexão

Verifique `config/conexao.php` e ajuste os dados para sua instalação local.

```php
$host = '127.0.0.1';
$porta = '3306';
$banco = 'veritas';
$usuario = 'root';
$senha = '';
```

> Exemplo de configuração local do XAMPP. Nunca publique senhas reais. Não utilize esta configuração em produção.

### 5. Configurar o armazenamento de arquivos

Crie, fora da pasta pública do Apache, a pasta:

```text
C:\xampp\veritas_storage\evidencias
```

Copie `config/configuracoes_locais.example.php` para `config/configuracoes_locais.php` e ajuste a constante:

```php
define(
    'PASTA_ARMAZENAMENTO_EVIDENCIAS',
    'C:/xampp/veritas_storage/evidencias/'
);
```

Garanta que o PHP tenha permissão de leitura e escrita. O arquivo local não deve ser versionado.

### 6. Acessar o sistema

Abra `http://localhost/veritas/` e cadastre uma conta de teste e um caso simulado.

## Principais rotas atuais

| Rota | Função |
| --- | --- |
| `index.php` | Entrada principal e roteamento |
| `index.php?pagina=cadastro` | Cadastro de usuário |
| `index.php?pagina=login` | Login |
| `index.php?pagina=painel` | Painel protegido |
| `index.php?pagina=casos` | Cadastro e listagem de casos |
| `index.php?pagina=caso&id=1` | Detalhes do caso |
| `index.php?pagina=pessoas&caso_id=1` | Pessoas do caso |
| `index.php?pagina=locais&caso_id=1` | Locais do caso |
| `index.php?pagina=acontecimentos&caso_id=1` | Acontecimentos |
| `index.php?pagina=evidencias&caso_id=1` | Evidências |
| `index.php?pagina=linha_tempo&caso_id=1` | Linha do tempo de acontecimentos |
| `index.php?pagina=baixar_arquivo&id=1` | Visualização protegida de arquivo |
| `index.php?pagina=sair` | Encerramento da sessão |

Os IDs acima são apenas exemplos. A rota `baixar_arquivo` atualmente exibe o arquivo inline; o download dedicado com nome original ainda será desenvolvido.

## Armazenamento de arquivos de evidências

O conteúdo dos arquivos não é salvo diretamente no banco. A tabela `arquivos` armazena metadados como nome original, nome interno, caminho relativo, tipo MIME, tamanho em bytes e identificação da evidência relacionada.

```text
evidencias 1 ─── N arquivos
```

A relação permite múltiplos arquivos por evidência, embora o formulário atual aceite um anexo por envio.

Os arquivos físicos ficam fora de `htdocs`. O controller consulta a propriedade do caso, valida o caminho e o tipo MIME e entrega o arquivo ao navegador. Os formatos permitidos são PDF, JPG e PNG. O limite configurado atualmente no código é 1 GB; o limite efetivo depende também do PHP e do servidor. Esse valor será reavaliado.

O código calcula SHA-256, mas o valor ainda não é persistido na tabela `arquivos`. Isso não constitui verificação de autenticidade ou cadeia de custódia.

## Segurança aplicada no protótipo

- Consultas preparadas com PDO e transações.
- Validação de dados recebidos por POST.
- Proteção das senhas com `password_hash()` e verificação com `password_verify()`.
- Controle de acesso por sessão e regeneração do identificador após login.
- Uso de `htmlspecialchars()` na exibição de dados.
- Filtragem de IDs e verificação de propriedade dos casos.
- Validação do tipo MIME, nomes internos aleatórios e armazenamento fora de `htdocs`.
- Entrega de arquivos pelo controller, sem endereço público direto do armazenamento.
- Redirecionamento HTTP 303 após cadastro bem-sucedido de evidência.

Esses recursos fazem parte do protótipo acadêmico e não representam uma certificação de segurança para uso em produção. Testes de autorização entre contas, proteção contra envios repetidos, tratamento de erros e limites de upload ainda requerem revisão.

Não versione dumps contendo registros, anexos de evidências, senhas, arquivos privados de configuração ou backups locais.

## Testes realizados — 26/12/2026

| Teste manual no XAMPP | Resultado informado pelo desenvolvedor |
| --- | --- |
| Cadastro de evidência e mensagem de sucesso | Aprovado |
| Upload e visualização de PDF e imagem | Aprovado |
| Fechamento do modal pelo botão e Esc | Aprovado |
| Permanência na página de evidências | Aprovado |
| Ampliação do modal | Aprovado |
| Atualização com F5 três vezes | Aprovado |
| Ausência de solicitação de reenvio | Aprovado |
| Apenas um registro TESTE PRG | Aprovado |
| Abrir e fechar modal sem novo cadastro | Aprovado |
| Acesso a arquivos de outra conta | Pendente |

## Limitações do projeto

O VERITAS:

- não substitui a análise de um advogado;
- não realiza consulta a tribunais ou órgãos oficiais;
- não determina culpa ou inocência;
- não valida a autenticidade de documentos;
- não realiza perícia digital;
- não implementa cadeia de custódia jurídica completa;
- não utiliza inteligência artificial para análise jurídica no escopo atual;
- não deve receber dados reais durante os testes acadêmicos;
- ainda está em fase de desenvolvimento.

## Acompanhamento da conclusão

A estimativa global anterior, de 18/11/2026, era de aproximadamente **50%**. Ela é mantida como registro histórico, não como medição atual. O percentual geral será recalculado quando houver critérios definidos para os módulos, testes, diagramas e documentação.

| Área | Situação atual |
| --- | --- |
| Estrutura inicial e ambiente | Implementados |
| Identidade visual | Implementada, refinamentos futuros |
| Cadastro, login e sessões | Funcionais |
| Casos e detalhes do caso | Funcionais |
| Pessoas e locais | Cadastro funcional |
| Acontecimentos | Cadastro funcional |
| Evidências | Cadastro funcional; PRG validado |
| Upload e visualização | Testados localmente |
| Autorização de arquivos | Implementada; testes negativos pendentes |
| Linha do tempo | Acontecimentos implementados; integração pendente |
| Alertas, filtros, auditoria e relatórios | Pendentes |
| Testes finais, MER, DER e documentação | Em desenvolvimento |

## Versionamento

As alterações devem ser registradas com commits descritivos. Exemplos:

```text
feat: adiciona cadastro de pessoas
feat: implementa visualização de evidências
fix: corrige reenvio do formulário de evidências
style: amplia modal de visualização
docs: atualiza README do projeto
```

## Próximas etapas

1. Validar a autorização de acesso aos arquivos.
2. Implementar download com nome original.
3. Associar pessoas aos acontecimentos e às evidências.
4. Concluir a linha do tempo integrada.
5. Implementar alertas explicáveis de possíveis inconsistências.
6. Implementar pesquisa, filtros, auditoria e relatórios.
7. Executar os testes funcionais, atualizar MER e DER e registrar resultados no TCC.

---

# Histórico do desenvolvimento

## Atualização — 26/12/2026

### Visualização e armazenamento de arquivos

Foi introduzido o `ArquivoController.php`, integrado ao roteamento principal, para permitir a visualização de documentos e imagens armazenados fora da pasta pública. O módulo de evidências passou a consultar a tabela `arquivos`, apresentar o nome do anexo e disponibilizar o botão de visualização.

O visualizador utiliza um modal HTML com iframe e JavaScript, ampliado para aproveitar a janela do navegador. Foram validados localmente a abertura de PDFs e imagens, o fechamento pelo botão e pela tecla Esc e a permanência na página.

### Correção de duplicações

Foi adotado o padrão Post/Redirect/Get com resposta HTTP 303 após o cadastro bem-sucedido. O teste com três atualizações da página confirmou que o formulário não foi reenviado e que apenas um registro de teste permaneceu no banco. Duplicações antigas foram identificadas, sem exclusão automática.

### Linha do tempo

A versão atual inclui uma página própria para consultar acontecimentos em ordem cronológica. A integração de evidências ainda será desenvolvida.

## Atualização — 18/11/2026

### Módulo de evidências

Foi implementado o módulo de evidências, permitindo o cadastro de informações relacionadas aos casos, como título, descrição, categoria, local, data e horário. As evidências são vinculadas diretamente ao caso correspondente e podem ser consultadas na página específica do módulo.

### Armazenamento de arquivos

A primeira implementação previa a tabela `arquivos_evidencia`, responsável por armazenar metadados dos arquivos associados às evidências, e a pasta externa ao diretório público do Apache para armazenar os arquivos físicos.

A estrutura inicial previa PDF, JPG e PNG, limite de 5 MB, verificação do tipo MIME, geração de nome interno aleatório e cálculo SHA-256. Esses dados descrevem a versão histórica; a implementação atual utiliza a tabela `arquivos` e tem as diferenças descritas acima.

## Atualização — 07/11/2026

Durante o desenvolvimento anterior, foram implementados e ajustados os módulos de autenticação, casos, pessoas, locais e acontecimentos.

A aplicação passou a possuir página inicial pública, cadastro, login, controle de sessão, logout e proteção das páginas internas. Também foram criados os módulos de organização de casos e de informações relacionadas ao caso.

Os acontecimentos passaram a ser apresentados em ordem cronológica, constituindo a base funcional da futura linha do tempo integrada.

Durante a implementação dos locais, foi identificada e corrigida uma inconsistência entre a tabela existente e o código PHP. A implementação passou a utilizar diretamente `locais.caso_id`, mantendo o código e o banco coerentes.

## Relações principais do banco

```text
usuarios 1 ─── N casos
casos N ─── N pessoas (via caso_pessoas)
casos 1 ─── N locais
casos 1 ─── N acontecimentos
casos 1 ─── N evidencias
evidencias 1 ─── N arquivos
acontecimentos N ─── 1 local opcional
```

A estrutura final do MER e do DER será revisada depois da conclusão dos módulos, para garantir que os diagramas representem exatamente o banco utilizado pelo sistema.

## Projeto acadêmico

Este repositório integra o desenvolvimento do Trabalho de Conclusão de Curso.

**Autor:** Cauan Jesus  
**Curso:** Informática com Ênfase em Programação  
**Instituição:** Fucapi  
**Orientador:** Walter Walker  
**Ano:** 2026

---

<div align="center">

### VERITAS

*Organize os fatos. Visualize a defesa, Marcha na Carreta e chave de pé até no Capeta.
*

Desenvolvido para fins acadêmicos.

</div>
