const mix = require("laravel-mix");
const path = require("path");
const webpack = require('webpack');

mix.js('resources/js/app.js', 'public/js')
    .vue()
    .postCss("resources/css/app.css", "public/css", [])
    .alias({
        "@": path.join(__dirname, "resources/js"),
    })
    .webpackConfig({
        resolve: {
            alias: {
                'pdfjs-dist': path.resolve(__dirname, 'node_modules/pdfjs-dist'),
            },
            fallback: {
                "zlib": require.resolve("browserify-zlib")
            }
        },
        plugins: [
            new webpack.ProvidePlugin({
                process: 'process/browser'
            }),

            new webpack.DefinePlugin({
                __VUE_PROD_HYDRATION_MISMATCH_DETAILS__: JSON.stringify(false)
            })
        ],
        module: {
            rules: [
                {
                    test: /pdf\.worker\.entry\.js$/,
                    use: [
                        {
                            loader: 'worker-loader',
                            options: {
                                filename: 'pdf.worker.js',
                                chunkFilename: '[id].pdf.worker.js',
                            },
                        },
                    ],
                },
            ],
        },
        stats: {
            children: true,
        },
        ignoreWarnings: [
            {
                module: /@vue\/compiler-sfc/,
                message: /Critical dependency: require function is used/
            }
        ]
    });

mix.disableNotifications();
