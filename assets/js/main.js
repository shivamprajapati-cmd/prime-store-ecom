$(document).ready(function () {
    console.log("Prime Store JS loaded.");

    // Initial Product Load
    function loadProducts() {
        $.ajax({
            url: '/prime-store/search.php',
            method: 'POST',
            success: function (data) {
                $('#product-list').html(data);
            }
        });
    }

    if ($('#product-list').length) {
        loadProducts();
    }

    // AJAX Search
    $('#search-input').on('keyup', function () {
        let query = $(this).val();
        $.ajax({
            url: '/prime-store/search.php',
            method: 'POST',
            data: { query: query },
            success: function (data) {
                $('#product-list').html(data);
            }
        });
    });

    // Update Cart Count
    function updateCartCount() {
        $.ajax({
            url: '/prime-store/cart_process.php',
            method: 'POST',
            data: { action: 'get_count' },
            dataType: 'json',
            success: function (data) {
                $('#cart-count').text(data.count);
            }
        });
    }
    updateCartCount();

    // Add to Cart Action
    $(document).on('click', '.add-to-cart', function () {
        let pid = $(this).data('id');
        let qty = $('#qty').val() || 1;
        $.ajax({
            url: '/prime-store/cart_process.php',
            method: 'POST',
            data: { action: 'add', product_id: pid, qty: qty },
            dataType: 'json',
            success: function (response) {
                if (response.status == 'success') {
                    updateCartCount();
                    alert(response.message);
                } else {
                    window.location.href = '/prime-store/login.php';
                }
            }
        });
    });
});
