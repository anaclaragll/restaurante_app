# Sistema de Gerenciamento de Restaurante

Um sistema completo de gerenciamento de restaurante desenvolvido em PHP com MySQL, compatível com XAMPP.

## Funcionalidades

O sistema oferece gerenciamento completo das seguintes entidades:

- **Clientes**: Cadastro, edição e exclusão de clientes com telefone
- **Despesas**: Controle de despesas com categorização e datas
- **Funcionários**: Gerenciamento de funcionários com cargo e salário
- **Garçons**: Cadastro de garçons para atendimento
- **Mesas**: Gerenciamento de mesas com número e capacidade
- **Pratos**: Cadastro de pratos com preços
- **Pedidos**: Criação e gerenciamento de pedidos com relacionamento a clientes, mesas e garçons
- **Usuários**: Gerenciamento de usuários do sistema (Admin e Garçom)
- **Estoque**: Controle de quantidade de pratos em estoque
- **Itens de Pedido**: Gerenciamento de itens associados a pedidos

## Requisitos

- XAMPP (PHP 7.0+, MySQL 5.7+)
- Navegador web moderno
- Conhecimento básico de PHP e MySQL

## Instalação

### 1. Preparar o Banco de Dados

1. Abra o phpMyAdmin (geralmente em `http://localhost/phpmyadmin`)
2. Crie um novo banco de dados chamado `restaurante`
3. Importe o arquivo `bd_restaurante.sql` fornecido
4. Verifique se todas as tabelas foram criadas corretamente

### 2. Configurar o Projeto

1. Localize a pasta `htdocs` do seu XAMPP (geralmente em `C:\xampp\htdocs` no Windows ou `/opt/lampp/htdocs` no Linux)
2. Copie a pasta `restaurante_app` para dentro de `htdocs`
3. O projeto estará acessível em `http://localhost/restaurante_app`

### 3. Configurar Conexão com Banco de Dados

O arquivo `config/config.php` já está configurado com as credenciais padrão do XAMPP:

```php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'restaurante');
```

Se você alterou as credenciais do MySQL, edite este arquivo com suas configurações.

## Estrutura do Projeto

```
restaurante_app/
├── config/
│   └── config.php              # Configuração de conexão com banco de dados
├── includes/
│   ├── header.php              # Cabeçalho com menu de navegação
│   └── footer.php              # Rodapé do site
├── admin/
│   ├── clientes.php            # Listagem de clientes
│   ├── clientes_create.php     # Adicionar cliente
│   ├── clientes_edit.php       # Editar cliente
│   ├── clientes_delete.php     # Deletar cliente
│   ├── despesas.php            # Listagem de despesas
│   ├── despesas_create.php     # Adicionar despesa
│   ├── despesas_edit.php       # Editar despesa
│   ├── despesas_delete.php     # Deletar despesa
│   ├── funcionarios.php        # Listagem de funcionários
│   ├── funcionarios_create.php # Adicionar funcionário
│   ├── funcionarios_edit.php   # Editar funcionário
│   ├── funcionarios_delete.php # Deletar funcionário
│   ├── garcons.php             # Listagem de garçons
│   ├── garcons_create.php      # Adicionar garçom
│   ├── garcons_edit.php        # Editar garçom
│   ├── garcons_delete.php      # Deletar garçom
│   ├── mesas.php               # Listagem de mesas
│   ├── mesas_create.php        # Adicionar mesa
│   ├── mesas_edit.php          # Editar mesa
│   ├── mesas_delete.php        # Deletar mesa
│   ├── pratos.php              # Listagem de pratos
│   ├── pratos_create.php       # Adicionar prato
│   ├── pratos_edit.php         # Editar prato
│   ├── pratos_delete.php       # Deletar prato
│   ├── pedidos.php             # Listagem de pedidos
│   ├── pedidos_create.php      # Adicionar pedido
│   ├── pedidos_edit.php        # Editar pedido
│   ├── pedidos_delete.php      # Deletar pedido
│   ├── usuarios.php            # Listagem de usuários
│   ├── usuarios_create.php     # Adicionar usuário
│   ├── usuarios_edit.php       # Editar usuário
│   ├── usuarios_delete.php     # Deletar usuário
│   ├── estoque.php             # Listagem de estoque
│   ├── estoque_create.php      # Adicionar item ao estoque
│   ├── estoque_edit.php        # Editar item do estoque
│   ├── estoque_delete.php      # Deletar item do estoque
│   ├── pedido_prato.php        # Listagem de itens de pedido
│   ├── pedido_prato_create.php # Adicionar item ao pedido
│   ├── pedido_prato_edit.php   # Editar item do pedido
│   └── pedido_prato_delete.php # Deletar item do pedido
├── css/
│   └── style.css               # Estilos CSS personalizados
├── js/
│   └── script.js               # Scripts JavaScript
├── index.php                   # Página inicial
└── README.md                   # Este arquivo
```

## Como Usar

### Acessar o Sistema

1. Inicie o XAMPP e certifique-se de que Apache e MySQL estão rodando
2. Abra seu navegador e acesse `http://localhost/restaurante_app`
3. Você verá a página inicial com links para todas as seções do sistema

### Operações CRUD

Cada seção do sistema segue o mesmo padrão:

- **Listar**: Clique no menu para ver a lista de itens
- **Criar**: Clique em "Adicionar Novo..." para criar um novo item
- **Editar**: Clique no botão "Editar" para modificar um item existente
- **Deletar**: Clique no botão "Excluir" para remover um item

### Dados de Teste

O banco de dados já vem com alguns dados de teste:

- **Usuários**: 
  - Admin: `admin` / `123`
  - Garçom: `garcom` / `123`
- **Clientes**: Ana e Carlos
- **Garçons**: João e Pedro
- **Mesas**: Mesa 1 (4 lugares) e Mesa 2 (6 lugares)
- **Pratos**: Pizza (R$ 50,00) e Refrigerante (R$ 8,00)
- **Pedidos**: Alguns pedidos de teste já cadastrados

## Segurança

**Importante**: Este é um sistema de aprendizado. Para um ambiente de produção, recomenda-se:

1. **Hashing de Senhas**: Implementar `password_hash()` e `password_verify()` para senhas
2. **Validação de Entrada**: Adicionar validações mais robustas
3. **Proteção CSRF**: Implementar tokens CSRF
4. **Autenticação**: Implementar sistema de login com sessões
5. **Permissões**: Adicionar controle de acesso baseado em roles
6. **SQL Injection**: Usar prepared statements (já implementado)
7. **HTTPS**: Usar conexão segura em produção

## Melhorias Futuras

- Implementar sistema de autenticação com login
- Adicionar relatórios e gráficos
- Implementar busca e filtros avançados
- Adicionar paginação nas listas
- Implementar API REST
- Adicionar validações de cliente (JavaScript)
- Melhorar design da interface
- Adicionar suporte a múltiplos idiomas

## Troubleshooting

### Erro de Conexão com Banco de Dados

Se receber um erro de conexão:

1. Verifique se MySQL está rodando no XAMPP
2. Confirme as credenciais em `config/config.php`
3. Certifique-se de que o banco de dados `restaurante` existe
4. Importe novamente o arquivo SQL se necessário

### Erro 404 - Página não encontrada

1. Verifique se o projeto está na pasta correta (`htdocs`)
2. Certifique-se de que a URL está correta: `http://localhost/restaurante_app`
3. Reinicie o Apache no XAMPP

### Erro de Permissão ao Deletar

Se não conseguir deletar um item:

1. Verifique se há relacionamentos com outras tabelas
2. Delete primeiro os itens relacionados
3. Depois delete o item principal

## Suporte

Para dúvidas ou problemas, consulte a documentação do XAMPP e PHP.

## Licença

Este projeto foi desenvolvido para fins educacionais.

---

**Desenvolvido com PHP e MySQL para XAMPP**
