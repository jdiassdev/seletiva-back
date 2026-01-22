# BO7EN - back

Este é o backend da aplicação desenvolvido em **Laravel** utilizando **Docker** (Laravel Sail) para o ambiente de desenvolvimento.

## 🚀 Como rodar o projeto

1. **Clone o repositório:**

    ```bash
    git clone https://github.com/jdiassdev/seletiva-back.git
    ```

    2. Abra a pasta o projeto

    ```bash
    cd seletiva-back
    ```

    3. Configure as variáveis de ambiente: Copie o arquivo de exemplo para o arquivo oficial .env

    ```bash
    cp .env.example .env
    ```

    4. Instale as dependências do Composer: (Certifique-se de ter o PHP e Composer instalados localmente)

    ```bash
    composer install
    ```

    5. Suba o banco de dados (Docker): Este comando iniciará o container do PostgreSQL confrme o arquivo docker-compose.yml

    ```bash
    docker-compose up -d
    ```

    6. Gere a chave da aplicação e rode as Migrations:

    ```bash
    php artisan migrate --seed
    ```

    7. Inicie o servidor local:

    ```bash
    php artisan serve
    ```

    ### caso precise resetar o banco:

    ```bash
     php artisan migrate:fresh --seed
    ```

    lembre de rodar as seed pois ele preenche as categorias com dados para teste 