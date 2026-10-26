# install app's dependencies

$ php version require >= 8.3
$ node version require >= 24.x


$ composer install

$ cp .env.example .env

# edit connect database

DB_HOST=127.0.0.1
DB_PORT=8889
DB_DATABASE=
DB_USERNAME=root
DB_PASSWORD=root

$ php artisan key:generate

$ php artisan migrate

$ php artisan migrate:fresh --seed

# generate mixing

$ pnpm install or yarn install
$ npm run dev or npm run build or yarn build

# and repeat generate mixing
$ pnpm dev
