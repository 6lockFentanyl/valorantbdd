
VALORANT - AGENT DATABASE

Projeto de persistência de objetos em PHP e MySQL.

O projeto possui duas classes de domínio que herdam
da classe abstrata Entidade:

- Agente
- Organizacao

Cada classe possui um DAO próprio e utiliza
a interface CrudDAOInterface.

COMO EXECUTAR

1. Inicie o servidor MySQL.
2. Execute o arquivo database.sql no MySQL.
3. Confira usuário, senha, host e porta em util/Conexao.php.
4. No terminal, entre na pasta do projeto.
5. Execute: php index.php

MENU

1 a 4 - Operações CRUD de agentes.
5 a 8 - Operações CRUD de organizações.
0 - Sair.
