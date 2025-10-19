<?php global $post, $product, $variant; ?>
    
  <div class="responsivness w-embed">
    <style>
body {
 font-size: 0.8333333333333334vw;
}
/* Max Font Size */
@media screen and (min-width:1920px) {
 body {font-size: 16px;}
}
/* Container Max Width */
.container {
  max-width: 1920px;
}
/* Min Font Size */
@media screen and (max-width:991px) {
 body {font-size: 8.258333333333335px;}
}
</style>
  </div>
  <div data-animation="default" data-collapse="medium" data-duration="400" data-easing="ease" data-easing2="ease" role="banner" class="navbar w-nav">
    <div class="navbar_wrapper">
      <nav role="navigation" class="nav-menu w-nav-menu">
        <div class="nav_parent_link">
          <a href="<?php echo _u('a23','link'); ?>" data-w-id="e0916ec7-41b8-5ed5-1002-53af9f406c14" class="nav_links w-nav-link" data-text="tn41996595" data-link="a23"><?php echo _u('tn41996595','text'); ?></a>
          <div data-w-id="e0916ec7-41b8-5ed5-1002-53af9f406c16" class="invisible_closer-braclet"></div>
        </div>
        <div class="nav_parent_link">
          <a href="<?php echo _u('a23','link'); ?>" data-w-id="e0916ec7-41b8-5ed5-1002-53af9f406c18" class="nav_links w-nav-link" data-text="tn3cac525e" data-link="a23"><?php echo _u('tn3cac525e','text'); ?></a>
          <div data-w-id="e0916ec7-41b8-5ed5-1002-53af9f406c1a" class="invisible_closer-accessories"></div>
        </div>
        <a href="<?php echo _u('a-aca1405','link'); ?>" class="nav_links w-nav-link" data-text="t4584e9ae" data-link="a-aca1405"><?php echo _u('t4584e9ae','text'); ?></a>
        <a href="<?php echo _u('a-65afd7f3','link'); ?>" class="nav-link w-nav-link" data-text="tn30193ccb" data-link="a-65afd7f3"><?php echo _u('tn30193ccb','text'); ?></a>
      </nav>
      <a href="<?php echo _u('a2f','link'); ?>" class="brand_logo w-nav-brand" data-link="a2f"><img loading="lazy" src="<?php echo udesly_get_image(_u('i7557fdff', 'img'))->src ?>" alt="<?php echo udesly_get_image(_u('i7557fdff', 'img'))->alt ?>" class="logo" data-img="i7557fdff" srcset="<?php echo udesly_get_image(_u('i7557fdff', 'img'))->srcset ?>"></a>
      <div class="menu_button w-nav-button">
        <div class="w-icon-nav-menu"></div>
      </div>
      <div class="top-right-elements"><img loading="lazy" src="<?php echo udesly_get_image(_u('i4cb56487', 'img'))->src ?>" alt="<?php echo udesly_get_image(_u('i4cb56487', 'img'))->alt ?>" class="search_icon" data-img="i4cb56487" srcset="<?php echo udesly_get_image(_u('i4cb56487', 'img'))->srcset ?>">
        <div data-node-type="commerce-cart-wrapper" data-open-product="" data-wf-cart-type="rightSidebar" data-wf-cart-query="" data-wf-page-link-href-prefix="" data-wf-cart-duration="350" class="w-commerce-commercecartwrapper">
          <a href="<?php echo _u('a23','link'); ?>" data-node-type="commerce-cart-open-link" aria-haspopup="dialog" aria-label="Open cart" role="button" class="w-commerce-commercecartopenlink cart-button w-inline-block" data-link="a23"><img loading="lazy" src="<?php echo udesly_get_image(_u('i4c993585', 'img'))->src ?>" alt="<?php echo udesly_get_image(_u('i4c993585', 'img'))->alt ?>" class="cart-icon" data-img="i4c993585" srcset="<?php echo udesly_get_image(_u('i4c993585', 'img'))->srcset ?>">
            <div class="w-commerce-commercecartopenlinkcount cart-quantity" data-text="t30"><?php echo _u('t30','text'); ?></div>
          </a>
          <div data-node-type="commerce-cart-container-wrapper" style="display:none" class="w-commerce-commercecartcontainerwrapper w-commerce-commercecartcontainerwrapper--cartType-rightSidebar cart-wrapper-2">
            <div role="dialog" data-node-type="commerce-cart-container" class="w-commerce-commercecartcontainer cart-container">
              <div class="w-commerce-commercecartheader">
                <h4 class="w-commerce-commercecartheading heading" data-text="tn77ee8913"><?php echo _u('tn77ee8913','text'); ?></h4>
                <a href="<?php echo _u('a23','link'); ?>" data-node-type="commerce-cart-close-link" role="button" aria-label="Close cart" class="w-commerce-commercecartcloselink w-inline-block" data-link="a23"><svg class="icon-3" width="16px" height="16px" viewBox="0 0 16 16">
                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                      <g fill-rule="nonzero" fill="#333333">
                        <polygon points="6.23223305 8 0.616116524 13.6161165 2.38388348 15.3838835 8 9.76776695 13.6161165 15.3838835 15.3838835 13.6161165 9.76776695 8 15.3838835 2.38388348 13.6161165 0.616116524 8 6.23223305 2.38388348 0.616116524 0.616116524 2.38388348 6.23223305 8"></polygon>
                      </g>
                    </g>
                  </svg></a>
              </div>
              <div class="w-commerce-commercecartformwrapper">
                <form data-node-type="commerce-cart-form" style="display:none" class="w-commerce-commercecartform">
                  <script type="text/x-wf-template" id="wf-template-e0916ec7-41b8-5ed5-1002-53af9f406c2e"><div data-node-type="cart-item"  class="w-commerce-commercecartitem"><img data-node-type="cart-item-image" class="image-6 w-commerce-commercecartitemimage"  src="<%= it.image %>" alt="<%= it.image %> image"><div data-node-type="cart-item-info"  class="w-commerce-commercecartiteminfo"><div data-node-type="cart-product-name" class="text-block-3 w-commerce-commercecartproductname" ><%= it.title %></div><div ><%= it.price %></div><ul  class="w-commerce-commercecartoptionlist"><% Object.entries(it.options).forEach( data =>  { %><li data-node-type="cart-option-list-item"><span data-node-type="cart-option-list-item-label" ><%= data[0] %></span><span>: </span><span data-node-type="cart-option-list-item-value" ><%= data[1] %></span></li><% }) %></ul><a data-node-type="cart-remove-link" class="remove-button" href="<%= it.remove_url %>" role="button" aria-label="Remove item from cart"  key="<%= it.key %>"><div class="text-block-2">Remove</div></a></div><input class="w-commerce-commercecartquantity cart-quantity-2" name="<%= it.key %>" type="text" required="" pattern="^[0-9]+$" inputmode="numeric" min="1" value="<%= it.quantity %>" data-node-type="cart-quantity"></div></script>
                  <div class="w-commerce-commercecartlist cart-list" data-wf-collection="database.commerceOrder.userItems" data-wf-template-id="wf-template-e0916ec7-41b8-5ed5-1002-53af9f406c2e"></div>
                  <div class="w-commerce-commercecartfooter cart-footer">
                    <div aria-live="polite" aria-atomic="true" class="w-commerce-commercecartlineitem">
                      <div>Subtotal</div>
                      <div class="w-commerce-commercecartordervalue"></div>
                    </div>
                    <div>
                      <div data-node-type="commerce-cart-quick-checkout-actions">
                        <a role="button" aria-haspopup="dialog" aria-label="Apple Pay" data-node-type="commerce-cart-apple-pay-button" tabindex="0" style="background-image:-webkit-named-image(apple-pay-logo-white);background-size:100% 50%;background-position:50% 50%;background-repeat:no-repeat" class="w-commerce-commercecartapplepaybutton" data-link="a3fbe8166" href="<?php echo _u('a3fbe8166','link'); ?>">
                          <div></div>
                        </a>
                        <a role="button" tabindex="0" aria-haspopup="dialog" data-node-type="commerce-cart-quick-checkout-button" style="display:none" class="w-commerce-commercecartquickcheckoutbutton" data-link="a3fbe8166" href="<?php echo _u('a3fbe8166','link'); ?>"><svg class="w-commerce-commercequickcheckoutgoogleicon" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="16" height="16" viewBox="0 0 16 16">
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
                      <a href="<?php echo wc_get_checkout_url() ?>" value="Continuer à payer" data-node-type="cart-checkout-button" class="w-commerce-commercecartcheckoutbutton checkout-button" data-loading-text="Hang Tight...">Continuer à payer</a>
                    </div>
                  </div>
                </form>
                <div class="w-commerce-commercecartemptystate">
                  <div aria-live="polite" aria-label="This cart is empty" data-text="t3d503d2b"><?php echo _u('t3d503d2b','text'); ?></div>
                </div>
                <div aria-live="assertive" style="display:none" data-node-type="commerce-cart-error" class="w-commerce-commercecarterrorstate">
                  <div class="w-cart-error-msg" data-w-cart-quantity-error="Product is not available in this quantity." data-w-cart-general-error="Something went wrong when adding this item to the cart." data-w-cart-checkout-error="Checkout is disabled on this site." data-w-cart-cart_order_min-error="The order minimum was not met. Add more items to your cart to continue." data-w-cart-subscription_error-error="Before you purchase, please use your email invite to verify your address so we can send order updates." data-text="tn1c765d0d"><?php echo _u('tn1c765d0d','text'); ?></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="dropdown_bracl1">
      <div class="nav_dropdown_braclets">
        <div data-w-id="85399a57-86ee-f3b0-4395-960d1aec45fd" class="for-closing-on-mogile"><img loading="lazy" src="<?php echo udesly_get_image(_u('in236820e8', 'img'))->src ?>" alt="<?php echo udesly_get_image(_u('in236820e8', 'img'))->alt ?>" class="image-8" data-img="in236820e8" srcset="<?php echo udesly_get_image(_u('in236820e8', 'img'))->srcset ?>">
          <div class="text-block-4" data-text="t1efce7"><?php echo _u('t1efce7','text'); ?></div>
        </div>
        <div class="wrapper-for_braclets">
          <div class="category_dropdown_wrapper breclet w-dyn-list">
            <div role="list" class="category_dropdown_list breclet w-dyn-items">
              <div role="listitem" class="category_dropdown_item w-dyn-item">
                <a href="#" class="link_category_dropdown w-inline-block"><img sizes="100vw" srcset="<?php echo udesly_get_image(_u('in169bfb95', 'img'))->srcset ?>" src="<?php echo udesly_get_image(_u('in169bfb95', 'img'))->src ?>" loading="lazy" alt="<?php echo udesly_get_image(_u('in169bfb95', 'img'))->alt ?>" class="image_category-navbar" data-img="in169bfb95">
                  <div class="for-responsivness">
                    <div class="heading_categories_div">
                      <h3 class="heading_categories"></h3>
                    </div>
                    <p class="subheading_categories"></p>
                  </div>
                </a>
              </div>
            </div>
            <div class="w-dyn-empty">
              <div>No items found.</div>
            </div>
          </div>
        </div>
      </div>
      <div data-w-id="e0916ec7-41b8-5ed5-1002-53af9f406c62" class="for_closing_popup"></div>
    </div>
    <div class="dropdown_accessories">
      <div class="nav_dropdown_braclets">
        <div data-w-id="0fa76883-fc58-baee-4090-9b5fef6160a5" class="for-closing-on-mogile"><img loading="lazy" src="<?php echo udesly_get_image(_u('in236820e8', 'img'))->src ?>" alt="<?php echo udesly_get_image(_u('in236820e8', 'img'))->alt ?>" class="image-8" data-img="in236820e8" srcset="<?php echo udesly_get_image(_u('in236820e8', 'img'))->srcset ?>">
          <div class="text-block-4" data-text="t1efce7"><?php echo _u('t1efce7','text'); ?></div>
        </div>
        <div class="wrapper-for_braclets">
          <a href="<?php echo _u('a42bfc9f','link'); ?>" class="link_category_dropdown w-inline-block" data-link="a42bfc9f"><img sizes="100vw" srcset="<?php echo udesly_get_image(_u('ie2605a4', 'img'))->srcset ?>" src="<?php echo udesly_get_image(_u('ie2605a4', 'img'))->src ?>" loading="lazy" alt="<?php echo udesly_get_image(_u('ie2605a4', 'img'))->alt ?>" class="image_category-navbar" data-img="ie2605a4">
            <div class="for_only_mobilitos">
              <div class="heading_categories_div">
                <h3 class="heading_categories" data-text="t42bfc9f"><?php echo _u('t42bfc9f','text'); ?></h3>
              </div>
              <p class="subheading_categories" data-text="t41b1680b"><?php echo _u('t41b1680b','text'); ?></p>
            </div>
          </a>
          <a href="<?php echo _u('a66c9a2db','link'); ?>" class="link_category_dropdown w-inline-block" data-link="a66c9a2db"><img sizes="100vw" srcset="<?php echo udesly_get_image(_u('ie09d6a2', 'img'))->srcset ?>" src="<?php echo udesly_get_image(_u('ie09d6a2', 'img'))->src ?>" loading="lazy" alt="<?php echo udesly_get_image(_u('ie09d6a2', 'img'))->alt ?>" class="image_category-navbar" data-img="ie09d6a2">
            <div class="for_only_mobilitos">
              <div class="heading_categories_div">
                <h3 class="heading_categories" data-text="tn35ccb545"><?php echo _u('tn35ccb545','text'); ?></h3>
              </div>
              <p class="subheading_categories" data-text="t41b1680b"><?php echo _u('t41b1680b','text'); ?></p>
            </div>
          </a>
          <a href="<?php echo _u('a-3bef025e','link'); ?>" class="link_category_dropdown w-inline-block" data-link="a-3bef025e"><img sizes="100vw" srcset="<?php echo udesly_get_image(_u('ie2605a4', 'img'))->srcset ?>" src="<?php echo udesly_get_image(_u('ie2605a4', 'img'))->src ?>" loading="lazy" alt="<?php echo udesly_get_image(_u('ie2605a4', 'img'))->alt ?>" class="image_category-navbar" data-img="ie2605a4">
            <div class="for_only_mobilitos">
              <div class="heading_categories_div">
                <h3 class="heading_categories" data-text="tn728a163e"><?php echo _u('tn728a163e','text'); ?></h3>
              </div>
              <p class="subheading_categories" data-text="t41b1680b"><?php echo _u('t41b1680b','text'); ?></p>
            </div>
          </a>
        </div>
      </div>
      <div data-w-id="e0916ec7-41b8-5ed5-1002-53af9f406c7b" class="for_closing_popup_accessories"></div>
    </div>
  </div>
  <div class="section_hero_product_dynamic">
    <div class="container_horizontal_bigger">
      <div class="product_images">
        <div class="wrapperitos_more_imagitos w-dyn-list">
          <div role="list" class="collection_list_more_images w-dyn-items">
            <div role="listitem" class="w-dyn-item">
              <a href="#" class="image_smaller w-inline-block w-lightbox"><img src="" loading="lazy" alt="" class="image-3">
                <script type="application/json" class="w-json">{"items":[],"group":"Product_la_image"}</script>
              </a>
            </div>
          </div>
          <div class="empty-state w-dyn-empty">
            <div class="text-block">No items found.</div>
          </div>
        </div>
        <a href="<?php echo _u('a23','link'); ?>" class="main_image_product w-inline-block w-lightbox" data-link="a23"><img src="" loading="lazy" alt="" class="image-2">
          <script type="application/json" class="w-json">{"items":[],"group":"Product_la_image"}</script>
        </a>
      </div>
      <div class="product_information">
        <h1 class="product_name"></h1>
        <p class="par_product_info"></p>
        <div class="div-block">
          <h2 class="pricing"></h2>
        </div><img src="<?php echo udesly_get_image(_u('in7211c042', 'img'))->src ?>" loading="lazy" alt="<?php echo udesly_get_image(_u('in7211c042', 'img'))->alt ?>" class="colours_for_future_use product" data-img="in7211c042" srcset="<?php echo udesly_get_image(_u('in7211c042', 'img'))->srcset ?>">
        <?php $product_type = $product->get_type(); ?><div data-product-type="<?php echo $product_type ?>" data-instock="<?php echo $variant->is_in_stock() ? true : false ?>" data-form-classes="{&quot;label&quot;:&quot;field-label&quot;,&quot;input[type=number]&quot;:&quot;w-commerce-commerceaddtocartquantityinput quantity&quot;,&quot;button&quot;:&quot;w-commerce-commerceaddtocartbutton add-to-cart-button&quot;}"><?php do_action( 'woocommerce_before_add_to_cart_form' ); ?>
          <?php switch($product_type) : ?><?php case 'simple' : ?><form data-node-type="commerce-add-to-cart-form" class="w-commerce-commerceaddtocartform default-state" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>" method="post" enctype="multipart/form-data"><label for="<?php echo "quantity_" . $product->get_ID(); ?>" class="field-label">Quantité</label><?php do_action( 'woocommerce_before_add_to_cart_quantity' ); ?><input type="number" pattern="^[0-9]+$" inputmode="numeric" id="<?php echo "quantity_" . $product->get_ID(); ?>" name="quantity" class="w-commerce-commerceaddtocartquantityinput quantity" value="<?php echo udesly_wc_get_quantity_input_value( $product ) ?>" <?php echo udesly_wc_get_quantity_input_min( $product ) ?> <?php echo udesly_wc_get_quantity_input_max( $product ) ?>><?php do_action( 'woocommerce_after_add_to_cart_quantity' ); ?>
            <div class="horizontall-two-buttons"><?php do_action( 'woocommerce_before_add_to_cart_button' ); ?><button type="submit" data-node-type="commerce-add-to-cart-button" data-loading-text="ajouter aux favoris" value="<?php echo esc_attr( $product->get_id() ); ?>" aria-busy="false" aria-haspopup="dialog" class="w-commerce-commerceaddtocartbutton add-to-cart-button" name="add-to-cart">ajouter aux favoris</button><?php do_action( 'woocommerce_after_add_to_cart_button' ); ?>
              <a data-node-type="commerce-buy-now-button" data-default-text="ajouter au panier" data-subscription-text="ajouter au panier" aria-busy="false" aria-haspopup="false" class="w-commerce-commercebuynowbutton buy-button" href="<?php echo _u('a5b9b4d46','link'); ?>" data-link="a5b9b4d46">ajouter au panier</a>
            </div>
          </form><?php break; ?><?php case 'external' : ?><form data-node-type="commerce-add-to-cart-form" class="w-commerce-commerceaddtocartform default-state" action="<?php echo esc_url($product->add_to_cart_url()) ?>" method="get">
            <div class="horizontall-two-buttons"><?php do_action( 'woocommerce_before_add_to_cart_button' ); ?><button type="submit" data-node-type="commerce-add-to-cart-button" data-loading-text="ajouter aux favoris" aria-busy="false" aria-haspopup="dialog" class="w-commerce-commerceaddtocartbutton add-to-cart-button"><?php echo esc_html( $product->single_add_to_cart_text() ); ?></button><?php wc_query_string_form_fields( $product->add_to_cart_url() ); ?><?php do_action( 'woocommerce_after_add_to_cart_button' ); ?>
              
            </div>
          </form><?php break; ?><?php case 'variable' : ?><?php $data = udesly_wc_get_variable_product_data(); ?><form data-node-type="commerce-add-to-cart-form" class="w-commerce-commerceaddtocartform default-state variations_form" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>" method="post" enctype="multipart/form-data" data-product_id="<?php echo absint( $product->get_id() ); ?>" data-product_variations="<?php echo $data['variations_attr'] ?>"><?php do_action('woocommerce_before_variations_form'); ?><?php if ( empty( $data['available_variations'] ) && false !== $data['available_variations'] ) :  ?><?php $no_variations = true; ?><?php else :  ?><label for="<?php echo "quantity_" . $product->get_ID(); ?>" class="field-label">Quantité</label><?php do_action( 'woocommerce_before_add_to_cart_quantity' ); ?><input type="number" pattern="^[0-9]+$" inputmode="numeric" id="<?php echo "quantity_" . $product->get_ID(); ?>" name="quantity" class="w-commerce-commerceaddtocartquantityinput quantity" value="<?php echo udesly_wc_get_quantity_input_value( $product ) ?>" <?php echo udesly_wc_get_quantity_input_min( $product ) ?> <?php echo udesly_wc_get_quantity_input_max( $product ) ?>><?php do_action( 'woocommerce_after_add_to_cart_quantity' ); ?>
            <div class="horizontall-two-buttons"><?php do_action( 'woocommerce_before_add_to_cart_button' ); ?><button type="submit" data-node-type="commerce-add-to-cart-button" data-loading-text="ajouter aux favoris" value="ajouter aux favoris" aria-busy="false" aria-haspopup="dialog" class="w-commerce-commerceaddtocartbutton add-to-cart-button" name="add-to-cart">ajouter aux favoris</button><?php do_action( 'woocommerce_after_add_to_cart_button' ); ?>
              <a data-node-type="commerce-buy-now-button" data-default-text="ajouter au panier" data-subscription-text="ajouter au panier" aria-busy="false" aria-haspopup="false" class="w-commerce-commercebuynowbutton buy-button" href="<?php echo _u('a5b9b4d46','link'); ?>" data-link="a5b9b4d46">ajouter au panier</a>
            </div>
          <?php endif; ?><input type="hidden" name="add-to-cart" value="<?php echo absint($product->get_id()); ?>"><input type="hidden" name="product_id" value="<?php echo absint($product->get_id()); ?>"><input type="hidden" name="variation_id" class="variation_id" value="<?php echo absint($variant->get_id()); ?>"><?php do_action('woocommerce_after_variations_form'); ?></form><?php break; ?><?php default : ?><?php udesly_render_wc_add_to_cart(); ?><?php endswitch; ?>
          <div tabindex="0" style="display:none" class="w-commerce-commerceaddtocartoutofstock">
            <div data-text="t7aaa2dac"><?php echo _u('t7aaa2dac','text'); ?></div>
          </div>
          <div aria-live="assertive" data-node-type="commerce-add-to-cart-error" style="display:none" class="w-commerce-commerceaddtocarterror">
            <div data-node-type="commerce-add-to-cart-error" data-w-add-to-cart-quantity-error="Product is not available in this quantity." data-w-add-to-cart-general-error="Something went wrong when adding this item to the cart." data-w-add-to-cart-mixed-cart-error="You can’t purchase another product with a subscription." data-w-add-to-cart-buy-now-error="Something went wrong when trying to purchase this item." data-w-add-to-cart-checkout-disabled-error="Checkout is disabled on this site." data-w-add-to-cart-select-all-options-error="Please select an option in each set." data-text="tn1c765d0d"><?php echo _u('tn1c765d0d','text'); ?></div>
          </div>
        <?php do_action( 'woocommerce_after_add_to_cart_form' ); ?></div>
      </div>
    </div>
  </div>
  <div class="section_three_boxes_footer">
    <div class="container_horizontal align_up">
      <div class="block_three_blocks">
        <h3 class="three_blocks_heading" data-text="tn7eefacef"><?php echo _u('tn7eefacef','text'); ?></h3>
        <p class="par_three_blocks" data-text="t67f40b81"><?php echo _u('t67f40b81','text'); ?></p>
      </div>
      <div class="block_three_blocks absolute">
        <h3 class="three_blocks_heading" data-text="t4584bea"><?php echo _u('t4584bea','text'); ?></h3>
        <p class="par_three_blocks" data-text="ta9f1a6d"><?php echo _u('ta9f1a6d','text'); ?></p>
      </div>
      <div class="block_three_blocks">
        <h3 class="three_blocks_heading" data-text="tn32374b50"><?php echo _u('tn32374b50','text'); ?></h3>
        <p class="par_three_blocks" data-text="tn45bf0604"><?php echo _u('tn45bf0604','text'); ?></p>
      </div>
    </div>
  </div>
  <div class="footer">
    <div class="container_footer">
      <a href="<?php echo _u('a23','link'); ?>" class="link_to_top w-inline-block" data-link="a23"><img src="<?php echo udesly_get_image(_u('i2526c001', 'img'))->src ?>" loading="lazy" alt="<?php echo udesly_get_image(_u('i2526c001', 'img'))->alt ?>" class="going_up" data-img="i2526c001" srcset="<?php echo udesly_get_image(_u('i2526c001', 'img'))->srcset ?>"></a>
      <div class="logo_and_arrow"><img src="<?php echo udesly_get_image(_u('i45dbc6cb', 'img'))->src ?>" loading="lazy" alt="<?php echo udesly_get_image(_u('i45dbc6cb', 'img'))->alt ?>" class="footer_logo" data-img="i45dbc6cb" srcset="<?php echo udesly_get_image(_u('i45dbc6cb', 'img'))->srcset ?>"></div>
      <div class="links_footer">
        <div class="text_block_footer" data-textarea="tan52394961"><?php echo _u('tan52394961', 'textarea'); ?></div>
        <div class="blocks_footer">
          <div class="services_footer_block">
            <div class="heading_of_footer_blocks" data-textarea="ta560f747e"><?php echo _u('ta560f747e', 'textarea'); ?></div>
            <a href="<?php echo _u('a18b16','link'); ?>" class="links_footer_actual" data-text="t10ef6" data-link="a18b16"><?php echo _u('t10ef6','text'); ?></a>
            <a href="<?php echo _u('a23','link'); ?>" class="links_footer_actual" data-text="tndf3a39e" data-link="a23"><?php echo _u('tndf3a39e','text'); ?></a>
          </div>
          <div class="juridique_footer_block">
            <div class="heading_of_footer_blocks" data-textarea="ta25a5549a"><?php echo _u('ta25a5549a', 'textarea'); ?></div>
            <a href="<?php echo _u('a564c6390','link'); ?>" class="links_footer_actual" data-text="t9b97b8b" data-link="a564c6390"><?php echo _u('t9b97b8b','text'); ?></a>
            <a href="<?php echo _u('a50e70fc3','link'); ?>" class="links_footer_actual" data-textarea="ta50b6e947" data-link="a50e70fc3"><?php echo _u('ta50b6e947', 'textarea'); ?></a>
            <a href="<?php echo _u('a23','link'); ?>" class="links_footer_actual" data-text="tn68d80214" data-link="a23"><?php echo _u('tn68d80214','text'); ?></a>
          </div>
          <div class="logo_block_footer"><img src="<?php echo udesly_get_image(_u('i198bde26', 'img'))->src ?>" loading="lazy" alt="<?php echo udesly_get_image(_u('i198bde26', 'img'))->alt ?>" class="logo_footeritos_in_block" data-img="i198bde26" srcset="<?php echo udesly_get_image(_u('i198bde26', 'img'))->srcset ?>">
            <a href="<?php echo _u('a23','link'); ?>" class="links_footer_actual" data-text="tn36846818" data-link="a23"><?php echo _u('tn36846818','text'); ?></a>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  