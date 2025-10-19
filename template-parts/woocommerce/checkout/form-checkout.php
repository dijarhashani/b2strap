<?php
// Exit if accessed directly
defined( 'ABSPATH' ) || exit;
?>
<?php global $checkout;
$checkout = $args['checkout'];
        
do_action( 'woocommerce_before_checkout_form', $checkout );         
?>
        
<form name="checkout" method="post" data-node-type="commerce-checkout-form-container" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data" class="checkout woocommerce-checkout w-commerce-commercecheckoutformcontainer checkout-form">

    <div class="w-commerce-commercelayoutcontainer w-container">
      <div class="w-commerce-commercelayoutmain">
        <div data-node-type="commerce-cart-quick-checkout-actions">
          <a role="button" tabindex="0" aria-haspopup="dialog" aria-label="Apple Pay" data-node-type="commerce-cart-apple-pay-button" style="background-image:-webkit-named-image(apple-pay-logo-white);background-size:100% 50%;background-position:50% 50%;background-repeat:no-repeat" class="w-commerce-commercecartapplepaybutton">
            <div></div>
          </a>
          <a role="button" tabindex="0" aria-haspopup="dialog" data-node-type="commerce-cart-quick-checkout-button" style="display:none" class="w-commerce-commercecartquickcheckoutbutton"><svg class="w-commerce-commercequickcheckoutgoogleicon" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="16" height="16" viewBox="0 0 16 16">
              <defs>
                <polygon id="google-mark-a" points="0 .329 3.494 .329 3.494 7.649 0 7.649"></polygon>
                <polygon id="google-mark-c" points=".894 0 13.169 0 13.169 6.443 .894 6.443"></polygon>
              </defs>
              <g fill="none" fill-rule="evenodd">
                <path fill="#4285F4" d="M10.5967,12.0469 L10.5967,14.0649 L13.1167,14.0649 C14.6047,12.6759 15.4577,10.6209 15.4577,8.1779 C15.4577,7.6339 15.4137,7.0889 15.3257,6.5559 L7.8887,6.5559 L7.8887,9.6329 L12.1507,9.6329 C11.9767,10.6119 11.4147,11.4899 10.5967,12.0469"></path>
                <path fill="#34A853" d="M7.8887,16 C10.0137,16 11.8107,15.289 13.1147,14.067 C13.1147,14.066 13.1157,14.065 13.1167,14.064 L10.5967,12.047 C10.5877,12.053 10.5807,12.061 10.5727,12.067 C9.8607,12.556 8.9507,12.833 7.8887,12.833 C5.8577,12.833 4.1387,11.457 3.4937,9.605 L0.8747,9.605 L0.8747,11.648 C2.2197,14.319 4.9287,16 7.8887,16"></path>
                <g transform="translate(0 4)">
                  <mask id="google-mark-b" fill="#fff">
                    <use xlink:href="#google-mark-a"></use>
                  </mask>
                  <path fill="#FBBC04" d="M3.4639,5.5337 C3.1369,4.5477 3.1359,3.4727 3.4609,2.4757 L3.4639,2.4777 C3.4679,2.4657 3.4749,2.4547 3.4789,2.4427 L3.4939,0.3287 L0.8939,0.3287 C0.8799,0.3577 0.8599,0.3827 0.8459,0.4117 C-0.2821,2.6667 -0.2821,5.3337 0.8459,7.5887 L0.8459,7.5997 C0.8549,7.6167 0.8659,7.6317 0.8749,7.6487 L3.4939,5.6057 C3.4849,5.5807 3.4729,5.5587 3.4639,5.5337" mask="url(#google-mark-b)"></path>
                </g>
                <mask id="google-mark-d" fill="#fff">
                  <use xlink:href="#google-mark-c"></use>
                </mask>
                <path fill="#EA4335" d="M0.894,4.3291 L3.478,6.4431 C4.113,4.5611 5.843,3.1671 7.889,3.1671 C9.018,3.1451 10.102,3.5781 10.912,4.3671 L13.169,2.0781 C11.733,0.7231 9.85,-0.0219 7.889,0.0001 C4.941,0.0001 2.245,1.6791 0.894,4.3291" mask="url(#google-mark-d)"></path>
              </g>
            </svg><svg class="w-commerce-commercequickcheckoutmicrosofticon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
              <g fill="none" fill-rule="evenodd">
                <polygon fill="#F05022" points="7 7 1 7 1 1 7 1"></polygon>
                <polygon fill="#7DB902" points="15 7 9 7 9 1 15 1"></polygon>
                <polygon fill="#00A4EE" points="7 15 1 15 1 9 7 9"></polygon>
                <polygon fill="#FFB700" points="15 15 9 15 9 9 15 9"></polygon>
              </g>
            </svg>
            <div>Pay with browser.</div>
          </a>
        </div>
        <div data-node-type="commerce-checkout-customer-info-wrapper" class="w-commerce-commercecheckoutcustomerinfowrapper">
          <div class="w-commerce-commercecheckoutblockheader">
            <h4 aria-level="2">Customer Info</h4>
            <div>* Required</div>
          </div>
          <fieldset class="w-commerce-commercecheckoutblockcontent"><?php foreach ( $checkout->get_checkout_fields( 'customer' ) as $key => $field ) {
            $field['label_class'][] = "w-commerce-commercecheckoutlabel";
            $field['input_class'][] = "w-commerce-commercecheckoutemailinput";
            woocommerce_form_field( $key, $field, $checkout->get_value( $key ) );
        }
        
         udesly_wc_account_fields($checkout, "w-commerce-commercecheckoutlabel", "w-commerce-commercecheckoutemailinput");
         ?></fieldset>
        </div>
        <?php do_action( 'woocommerce_checkout_billing' ); do_action('woocommerce_checkout_shipping'); ?>
        <?php if (WC()->cart->needs_shipping() && WC()->cart->show_shipping()) : ?><div data-node-type="commerce-checkout-shipping-methods-wrapper" class="w-commerce-commercecheckoutshippingmethodswrapper"><?php do_action( 'woocommerce_review_order_before_shipping' ); ?>
          <div class="w-commerce-commercecheckoutblockheader">
            <h4 aria-level="2">Shipping Method</h4>
          </div>
          <?php wc_cart_totals_shipping_html(); ?>
        <?php do_action( 'woocommerce_review_order_after_shipping' ); ?></div><?php endif  ?>
        <?php woocommerce_checkout_payment(); ?>
        
        <div class="w-commerce-commercecheckoutorderitemswrapper">
          <div class="w-commerce-commercecheckoutsummaryblockheader">
            <h4 aria-level="2">Items in Order</h4>
          </div>
          <fieldset class="w-commerce-commercecheckoutblockcontent">
            <script type="text/x-wf-template" id="wf-template-6446868c20b27c0cb5bc200a000000000086"><div data-node-type="checkout-order-item" class="w-commerce-commercecheckoutorderitem"><img data-node-type="cart-item-image" template-part-bind="6446868c20b27c0cb5bc200a000000000088" class="w-commerce-commercecartitemimage" src="<%= it.image %>" alt="<%= it.image %> image"><div data-node-type="checkout-order-item-description-wrapper" class="w-commerce-commercecheckoutorderitemdescriptionwrapper"><div data-node-type="cart-product-name" template-part-bind="6446868c20b27c0cb5bc200a00000000008a" class="w-commerce-commercecartproductname"><%= it.title %></div><div data-node-type="checkout-order-item-quantity-wrapper" class="w-commerce-commercecheckoutorderitemquantitywrapper"><div>Quantity: </div><div template-part-bind="6446868c20b27c0cb5bc200a00000000008e"><%= it.quantity %></div></div><ul data-node-type="checkout-order-item-option-list" template-part-bind="6446868c20b27c0cb5bc200a00000000008f" class="w-commerce-commercecheckoutoptionlist"><% Object.entries(it.options).forEach( data =>  { %><li data-node-type="checkout-order-item-option-list-item"><span data-node-type="checkout-order-item-option-list-item-label"><%= data[0] %></span><span>: </span><span data-node-type="checkout-order-item-option-list-item-value"><%= data[1] %></span></li><% }) %></ul></div><div template-part-bind="6446868c20b27c0cb5bc200a000000000095"><%= it.rowTotal %></div></div></script>
            <div role="list" class="w-commerce-commercecheckoutorderitemslist" data-wf-collection="database.commerceOrder.userItems" data-wf-template-id="wf-template-6446868c20b27c0cb5bc200a000000000086"></div>
          </fieldset>
        </div>
      </div>
      <div class="w-commerce-commercelayoutsidebar">
        <?php do_action( 'woocommerce_checkout_order_review' ); ?>
        <?php do_action( 'woocommerce_review_order_before_submit' ); ?><button href="#" value="Place Order" data-node-type="commerce-checkout-place-order-button" class="w-commerce-commercecheckoutplaceorderbutton submit-button-2" data-loading-text="Placing Order..." style="width: 100%;" type="submit">Place Order</button><?php do_action( 'woocommerce_review_order_after_submit' ); ?><?php wp_nonce_field( 'woocommerce-process_checkout', 'woocommerce-process-checkout-nonce' ); ?><?php if (!is_ajax()) { do_action( 'woocommerce_review_order_after_payment' ); } ?>
        <?php get_template_part('template-parts/woocommerce/checkout/checkout-errors') ?><?php wc_get_template( 'checkout/terms.php' ); ?>
      </div>
    </div>
  
</form>
<?php if (wc_coupons_enabled()) : ?><form class="checkout_coupon woocommerce-form-coupon" id="coupon_form" method="post" style="display:none"></form><?php endif; ?>
<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
 