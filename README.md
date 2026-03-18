# Desafio Técnico: API de Gestão Hoteleira

Desenvolvido por Wendel Santana Santos como parte do processo seletivo para vaga de estágio na Focomultimídia.

---

## Sobre o projeto

API RESTful desenvolvida em PHP com o framework Laravel para gerenciamento de hotéis, quartos e reservas. O sistema permite a importação de dados a partir de arquivos XML, além de oferecer endpoints para criação, leitura, atualização e exclusão dos recursos.

---

## Tecnologias utilizadas

- PHP 8.x
- Laravel 12
- MySQL
- Eloquent ORM
- Dedoc Scramble (documentação automática da API)

---

## Requisitos

- PHP 8.x
- Composer
- MySQL

---

## Instalação

Clone o repositório e instale as dependências:

```bash
git clone <url-do-repositorio>
cd hotel_api
composer install
```

Copie o arquivo de configuração e configure as variáveis de ambiente:

```bash
# Linux/Mac
cp .env.example .env

# Windows
copy .env.example .env
```

Em seguida gere a chave de aplicação:

```bash
php artisan key:generate
```

Edite o arquivo `.env` com as credenciais do seu banco de dados:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hotel_api
DB_USERNAME=root
DB_PASSWORD=sua_senha
```

Execute as migrations para criar as tabelas no banco de dados:

```bash
php artisan migrate
```

---

## Importação dos dados XML

Os arquivos XML devem ser colocados na pasta `database/xml/` com os seguintes nomes:

- `hotels.xml`
- `rooms.xml`
- `reservations.xml`

Para importar os dados, execute o comando:

```bash
php artisan app:read-xml
```

O comando importa os dados na ordem correta respeitando as dependências entre as tabelas. Caso o comando seja executado mais de uma vez, os dados existentes serão atualizados sem duplicação.

---

## Iniciando o servidor

```bash
php artisan serve
```

A API estará disponível em `http://127.0.0.1:8000`.

---

## Documentação da API

A documentação interativa gerada automaticamente pelo Scramble está disponível em:

```
http://127.0.0.1:8000/docs/api
```

---

## Endpoints disponíveis

### Hotels

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| GET | /api/hotels | Lista todos os hotéis |
| POST | /api/hotels | Cria um hotel |
| GET | /api/hotels/{id} | Retorna um hotel |
| PUT | /api/hotels/{id} | Atualiza um hotel |
| DELETE | /api/hotels/{id} | Remove um hotel |

### Rooms

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| GET | /api/rooms | Lista todos os quartos |
| POST | /api/rooms | Cria um quarto |
| GET | /api/rooms/{id} | Retorna um quarto |
| PUT | /api/rooms/{id} | Atualiza um quarto |
| DELETE | /api/rooms/{id} | Remove um quarto |

### Reservations

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| GET | /api/reservations | Lista todas as reservas |
| POST | /api/reservations | Cria uma reserva |
| GET | /api/reservations/{id} | Retorna uma reserva |
| PUT | /api/reservations/{id} | Atualiza uma reserva |
| DELETE | /api/reservations/{id} | Remove uma reserva |

Todas as respostas são retornadas no formato JSON.

---

## Decisões técnicas

### API Resources como camada de formatação

Foi utilizada a classe `JsonResource` do Laravel para formatar as respostas da API. Essa camada permite controlar com precisão quais campos são expostos em cada endpoint, evitando que dados internos sejam retornados inadvertidamente. Embora dispensável para o escopo do desafio, foi implementada como boa prática e para demonstrar controle sobre o contrato da API.

### Geração automática de ID

Como os IDs dos recursos importados pelo XML são definidos pelo sistema de origem, o autoincrement padrão do Laravel foi desativado. Para que a API também funcione sem que o cliente precise fornecer um ID manualmente, foi implementado o evento `creating` no Model, que gera um ID numérico aleatório quando nenhum é fornecido. Dessa forma, tanto a importação via XML quanto a criação via API funcionam corretamente.

### Campo reservation_date

No XML original, a data e a hora da reserva estavam em campos separados (`date` e `time`). A decisão foi combiná-los em um único campo `reservation_date` do tipo `datetime`, o que facilita consultas por período e torna o dado mais direto. Quando uma reserva é criada via API, esse campo é preenchido automaticamente com a data e hora atuais.

### Regra de disponibilidade de quartos

Embora não seja um requisito do nível de estágio, foi implementada uma regra de disponibilidade no endpoint de criação de reservas (`POST /api/reservations`).

**Definição da regra:** um quarto não pode ser reservado se já existir uma reserva ativa para ele em um período que se sobreponha ao solicitado. A sobreposição é verificada considerando três cenários possíveis:

- A data de entrada da nova reserva cai dentro de uma reserva já existente
- A data de saída da nova reserva cai dentro de uma reserva já existente
- A nova reserva engloba completamente uma reserva já existente

Quando há conflito, a API retorna status `409 Conflict` com uma mensagem informando que o quarto não está disponível para o período solicitado. A verificação é feita diretamente no banco de dados através de uma query Eloquent, sem necessidade de carregar todos os registros em memória.

### CRUD completo além do escopo pedido

O desafio solicitava apenas o CRUD de quartos e um endpoint de criação de reservas. Optei por implementar o CRUD completo também para hotéis e reservas, visando entregar um sistema mais coeso e demonstrar compreensão da arquitetura REST. Essa decisão foi tomada após garantir que os requisitos obrigatórios estavam funcionando corretamente.

### Documentação com Scramble

O pacote Dedoc Scramble foi utilizado para gerar a documentação da API automaticamente a partir dos controllers. O L5-Swagger, citado no enunciado, não possui suporte ao Laravel 12 no momento, portanto o Scramble foi adotado como alternativa moderna e compatível.

---

## Arquitetura e padrões utilizados

O projeto foi estruturado seguindo o padrão MVC (Model-View-Controller), adaptado para o contexto de uma API onde não há camada de visualização. A responsabilidade de cada camada foi mantida bem definida: os Models concentram as regras de acesso e relacionamento com o banco de dados, os Controllers orquestram o fluxo de cada requisição, e os Resources formatam as respostas entregues ao cliente.

O acesso ao banco de dados foi feito inteiramente através do Eloquent ORM, que abstrai o SQL em métodos PHP. Isso traz ganhos de legibilidade, segurança contra SQL injection e portabilidade entre diferentes bancos de dados. Camadas adicionais como API Resources, validações separadas por método e tratamento centralizado de erros foram implementadas também com fins de aprendizado, reconhecendo que para o escopo do desafio algumas delas seriam dispensáveis.

---

## Abstrações realizadas sobre os dados XML

Alguns campos dos arquivos XML originais foram adaptados para melhorar a modelagem do banco de dados:

- Os campos `first_name` e `last_name` do cliente foram mantidos separados em vez de concatenados em um único campo `name`, facilitando buscas e ordenações futuras.
- Os campos `date` e `time` da reserva foram combinados em um único campo `reservation_date` do tipo `datetime`, tornando o dado mais direto e adequado para consultas por período.
- O atributo `type` do campo `guest_count` foi omitido pois nos dados fornecidos o único valor presente era `adult`. O campo `guest_count` armazena apenas a contagem numérica. Caso necessário, o schema pode ser expandido para uma tabela separada com colunas `type` e `count`.
- O campo `meal_plan` foi normalizado removendo o ponto final presente nos valores do XML, garantindo consistência na validação e no armazenamento.

---

## Aprendizado

Este desafio representou um aprendizado significativo. O projeto foi desenvolvido com conhecimento prévio limitado ou nenhum sobre Laravel, PHP orientado a objetos e ferramentas como o Scramble. Cada decisão técnica foi tomada com base em pesquisa na documentação oficial e compreensão dos conceitos envolvidos, o que tornou o processo tanto desafiador quanto enriquecedor.

---

## Potencial de crescimento

O escopo atual do projeto tem espaço considerável para evoluir. Algumas melhorias naturais seriam:

- Validação de disponibilidade baseada no `inventory_count` do quarto, controlando o número de unidades disponíveis por período em vez de bloquear completamente novas reservas.
- Distribuição de hóspedes considerando a capacidade de cada tipo de quarto.
- Suporte a diferentes tipos de hóspedes além de adultos, como crianças e bebês.
- Campos de desconto e tarifas dinâmicas por período.
- Autenticação e controle de acesso aos endpoints.
- Testes automatizados com PHPUnit para garantir a integridade do sistema em futuras alterações.

---

## Estrutura do projeto

```
app/
    Console/Commands/       — Comando de importação XML
    Http/
        Controllers/        — Controllers da API
        Resources/          — Formatação das respostas JSON
    Models/                 — Models e relacionamentos
database/
    migrations/             — Estrutura das tabelas
    xml/                    — Arquivos XML de dados iniciais
routes/
    api.php                 — Rotas da API
```

---

## Ferramentas de desenvolvimento

Durante o desenvolvimento foi utilizado o Postman para testar e validar os endpoints da API manualmente. O Postman não é uma dependência do projeto mas é recomendado para quem quiser explorar os endpoints além da documentação interativa do Scramble.

---

## Referências

- PHP — https://www.php.net/docs.php
- Laravel — https://laravel.com/docs
- Dedoc Scramble — https://scramble.dedoc.co
- Postman — https://www.postman.com