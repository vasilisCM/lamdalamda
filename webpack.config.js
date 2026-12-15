const path = require("path");

module.exports = {
  mode: "development",
  entry: {
    global: path.resolve(__dirname, "src/js/index.js"), // Global

    home: path.resolve(__dirname, "src/js/pages/home.js"), // Home
    posts: path.resolve(__dirname, "src/js/pages/posts.js"), // Posts
    single: path.resolve(__dirname, "src/js/pages/single.js"), // Single Post

    about: path.resolve(__dirname, "src/js/pages/about.js"), // About
    company: path.resolve(__dirname, "src/js/pages/company.js"), // Company
    contact: path.resolve(__dirname, "src/js/pages/contact.js"), // Contact
    products: path.resolve(__dirname, "src/js/pages/products.js"), // Products

    // woocommerce: path.resolve(__dirname, "src/js/woocommerce/woocommerce.js"), // Woocommerce
    // archiveProduct: path.resolve(
    //   __dirname,
    //   "src/js/woocommerce/archiveProduct.js"
    // ),
    // Single Product
    // singleProduct: path.resolve(
    //   __dirname,
    //   "src/js/woocommerce/singleProduct.js"
    // ),
    // Single Product
    // cart: path.resolve(__dirname, "src/js/woocommerce/cart.js"),
    // Woocommerce
  },
  output: {
    filename: "[name].bundle.js",
    path: path.resolve(__dirname, "dist"),
  },
  watch: true,
};
