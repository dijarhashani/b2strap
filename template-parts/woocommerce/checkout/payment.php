<?php
// Exit if accessed directly
defined( 'ABSPATH' ) || exit;
?>
<?php 
if ( ! is_ajax() ) {
  do_action( 'woocommerce_review_order_before_payment' );
}

$empty_message = apply_filters( 'woocommerce_no_available_payment_methods_message', WC()->customer->get_billing_country() ? esc_html__( 'Sorry, it seems that there are no available payment methods for your state. Please contact us if you require assistance or wish to make alternate arrangements.', 'woocommerce' ) : esc_html__( 'Please fill in your details above to see available payment methods.', 'woocommerce' ) ) ;

?>

<div class="w-commerce-commercecheckoutpaymentinfowrapper woocommerce-checkout-payment" id="payment">
          <div class="w-commerce-commercecheckoutblockheader">
            <h4 aria-level="2">Payment Info</h4>
            <div>* Required</div>
          </div>
          <fieldset>
            
            <div data-node-type="commerce-checkout-shipping-methods-list" class="w-commerce-commercecheckoutshippingmethodslist payment_methods" data-wf-collection="database.commerceOrder.availableShippingMethods" data-wf-template-id="wf-template-6446868c20b27c0cb5bc200a000000000042"><?php if ( ! empty( $available_gateways ) ) : ?><?php foreach ($available_gateways as $gateway) : ?><?php wc_get_template( 'checkout/payment-method.php', array( 'gateway' => $gateway ) ); ?><?php endforeach ?></div>
            <?php else :  ?><div data-node-type="commerce-checkout-shipping-methods-empty-state" class="w-commerce-commercecheckoutshippingmethodsemptystate">
              <div><?php echo $empty_message ?></div>
            </div><?php endif; ?>
          </fieldset>
        </div>
 