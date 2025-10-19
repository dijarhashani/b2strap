<script type="text/javascript">var $ = window.jQuery;</script><script src="<?php echo get_template_directory_uri(); ?>/assets/js/b2strap.js?v=1691845065" type="text/javascript"></script><!--
Add this script before the closing
tag in your Webflow custom code area
-->
<script>
// Function to get the value of a query parameter from the URL
function getQueryParam(name) {
const urlParams = new URLSearchParams(window.location.search);
return urlParams.get(name);
}
// Function to add product to the cart (replace this with your specific cart integration logic)
function addToCart(product) {
// Replace this with your specific cart integration logic.
// For example, you can make an API call to your backend to add the product to the cart.
console.log(`Adding ${product} to cart.`);
}
// Check if the URL contains the product parameter and if it's set to "hello"
const productParam = getQueryParam('product');
// Check if the referrer matches the specific URL 'https://b2strap-test.adding.ch/'
const referrer = document.referrer;
const allowedReferrer = 'https://b2strap-test.adding.ch/';
if (referrer.startsWith(allowedReferrer) && productParam === 'Nato5') {
// Perform the action to add the product to the cart
addToCart('nato-5');
}
</script>
<script>document.querySelectorAll('form[name="checkout"] select').forEach( select => select.className = "w-commerce-commercecheckoutshippingcountryselector")</script></body>