import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input:['resources/css/app.css',
                 'resources/js/app.js',
                 'resources/js/login.js',
                 'resources/js/logout.js',
                 'resources/js/Index.js',
                 
                 'resources/js/cadastroColaborador.js',
                 'resources/js/cadastroUsuario.js',
                 'resources/js/painelgeral.js',
                 'resources/js/tabela.js',
                 'resources/js/editar_veiculo.js',
                 'resources/js/editar_colaborador.js',
                 'resources/js/editar_usuario.js',

                 'resources/css/CadastroUsuario.css',
                 'resources/css/CadastroColaborador.css',
                 'resources/css/footer.css',
                 'resources/css/login.css',
                 'resources/css/editar_veiculo.css',
                ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
