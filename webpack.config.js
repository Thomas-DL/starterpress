const path = require('path');
const MiniCssExtractPlugin = require('mini-css-extract-plugin');
const CssMinimizerPlugin = require('css-minimizer-webpack-plugin');
const { CleanWebpackPlugin } = require('clean-webpack-plugin');

module.exports = {
  mode: 'production', // 'production' or 'development'
  entry: {
    style: './Theme/Resources/scss/main.scss',
    script: './Theme/Resources/js/main.js',
  },
  output: {
    path: path.resolve(__dirname, 'Theme/Resources/dist'),
    filename: 'js/[name].js',
  },
  module: {
    rules: [
      {
        test: /\.scss$/,
        use: [
          MiniCssExtractPlugin.loader, // Extrait le CSS dans un fichier séparé
          'css-loader', // Charge et interprète les fichiers CSS
          'sass-loader', // Compile les fichiers SCSS en CSS
        ],
      },
      {
        test: /\.js$/, // Traite les fichiers JS
        exclude: /node_modules/,
        use: {
          loader: 'babel-loader', // Convertit le JS moderne en JS compatible navigateurs
          options: {
            presets: ['@babel/preset-env'],
          },
        },
      },
    ],
  },
  plugins: [
    new CleanWebpackPlugin(),
    new MiniCssExtractPlugin({
      filename: 'css/style.min.css',
    }),
  ],
  optimization: {
    minimize: true,
    minimizer: [
      new CssMinimizerPlugin(),
    ],
  },
  watch: true,
};