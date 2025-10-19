<?php
// Exit if accessed directly
defined( 'ABSPATH' ) || exit;
?>
<?php $item = udesly_wc_itemize_gateway($gateway); ?>
                    
                   
                   <li><label class="w-commerce-commercecheckoutshippingmethoditem <?php echo "wc_payment_method payment_method_" . esc_attr($item->id) . ( $item->chosen ? " chosen" : ""); ?>"><input type="radio" required="" name="payment_method" class="input-radio" id="<?php echo "payment_method_" . esc_attr($item->id); ?>" value="<?php echo esc_attr($item->id); ?>" <?php echo checked( $item->chosen, true ); ?> data-order_button_text="<?php echo esc_attr( $item->order_button_text ); ?>">
                <div class="w-commerce-commercecheckoutshippingmethoddescriptionblock">
                  <div class="w-commerce-commerceboldtextblock"></div>
                  <div></div>
                </div>
                <div></div>
              </label></li>
 