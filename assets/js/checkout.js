<?php
/**
 * WooCommerce Custom bKash/Nagad Checkout Step Integration
 *
 * @package MotoGear
 */
?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const body = document.body;
    
    // Listen for payment method changes.
    body.addEventListener('payment_method_selected', attachManualTransactionFieldListener);
    body.addEventListener('updated_checkout', attachManualTransactionFieldListener);
    
    function attachManualTransactionFieldListener() {
        const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
        const customField = document.getElementById('custom-gateway-fields');
        
        if(!customField) return;

        const checkMethod = () => {
            const selected = document.querySelector('input[name="payment_method"]:checked');
            if(selected && (selected.value === 'bkash' || selected.value === 'nagad' || selected.value === 'rocket')) {
                customField.style.display = 'block';
            } else {
                customField.style.display = 'none';
            }
        };

        checkMethod();
        
        paymentMethods.forEach(method => method.addEventListener('change', checkMethod));
    }
});
</script>
