const path = require('path');

module.exports = {
  mode: 'development',
  watch: true,
  entry: ['./resources/js/index.js', './resources/js/data.js'],
  output: {
    filename: 'main.js',
    path: path.resolve(__dirname, './resources/js/')
  },
  module: {
    rules: [
      { test: /\.css$/, use: ['style-loader', 'css-loader'] }
    ]
  }
}