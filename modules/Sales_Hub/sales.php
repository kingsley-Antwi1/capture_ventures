<?php
require_once __DIR__ . "/../../core/auth_check.php";
include __DIR__ . "/../../includes/header.php";
?>

<style>
    @media (max-width: 1000px) {
        .sales-layout {
            grid-template-columns: 1fr !important;
            gap: 15px !important;
        }
        .side-panel {
            position: static !important;
        }
    }
</style>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <h2 style="margin:0; display:flex; align-items:center; gap:10px;"><span>💰</span> Digital Sales Point</h2>
    <div style="text-align: right; opacity: 0.7; font-size: 13px; font-weight: 500;">
        <span id="currentDate"></span>
    </div>
</div>

<div class="sales-layout" style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 25px; align-items: start;">
    
    <!-- LEFT PANEL: Search & Selection -->
    <div class="main-panel" style="background:var(--card); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); padding:25px; border-radius:var(--radius); box-shadow:var(--shadow); border: 1px solid var(--glass-border);">
        <div style="margin-bottom: 20px;">
            <h4 style="margin: 0 0 15px; font-size: 16px; display: flex; align-items: center; gap: 8px;"><span>🔍</span> Find Products</h4>
            <div style="position: relative;">
                <input class="input" type="text" id="search" placeholder="Type name or scan barcode..." style="padding: 15px 15px 15px 45px; font-size: 15px; border-radius: 12px;">
                <span style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); opacity: 0.5; font-size: 20px;">🔎</span>
            </div>
        </div>

        <div class="table-wrap" style="max-height: 500px; overflow-y: auto; border: 1px solid var(--glass-border); border-radius: 12px;">
            <table style="width: 100%; border-collapse: collapse; background:transparent;">
                <thead style="background: rgba(255,255,255,0.02); position: sticky; top: 0; z-index: 10;">
                    <tr>
                        <th style="padding: 12px; text-align: left; font-size: 12px; color: var(--muted); text-transform: uppercase;">Product</th>
                        <th style="padding: 12px; text-align: center; font-size: 12px; color: var(--muted); text-transform: uppercase;">Stock</th>
                        <th style="padding: 12px; text-align: center; font-size: 12px; color: var(--muted); text-transform: uppercase;">Price</th>
                        <th style="padding: 12px; text-align: right; font-size: 12px; color: var(--muted); text-transform: uppercase;">Action</th>
                    </tr>
                </thead>
                <tbody id="product_result" style="font-size: 14px;">
                    <tr><td colspan='4' style="padding: 40px; text-align: center; color: var(--muted); opacity: 0.7;">Start typing to search products...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- RIGHT PANEL: Cart & Finalize -->
    <div class="side-panel" style="position: sticky; top: 20px;">
        <div class="main-panel" style="background: var(--card); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); padding: 25px; border-radius: var(--radius); box-shadow: var(--shadow); border: 1px solid var(--glass-border); border-top: 4px solid var(--brand);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h4 style="margin: 0; font-size: 18px; display: flex; align-items: center; gap: 8px;"><span>🧾</span> Billing Cart</h4>
                <button class="btn btn-dark" style="padding: 4px 10px; font-size: 10px; opacity: 0.7; background: #64748b;" onclick="clearCart()">Reset Cart</button>
            </div>

            <div style="max-height: 300px; overflow-y: auto; margin-bottom: 20px; border-bottom: 1px dashed var(--glass-border); padding-bottom: 15px;">
                <div id="cart_items_container">
                    <!-- Items will appear here -->
                    <div style="text-align: center; padding: 30px; color: var(--muted); font-style: italic;">Your cart is empty</div>
                </div>
            </div>

            <!-- Customer Details inside Cart Panel -->
            <div style="margin-bottom: 25px;">
                <label style="font-size: 11px; font-weight: 800; color: var(--muted); display: block; margin-bottom: 5px; text-transform: uppercase;">Customer Information</label>
                <input type="text" id="customer_name" class="input" placeholder="Enter name or walk-in..." style="padding: 12px; font-size: 14px; border-radius: 8px; border: 1px solid var(--glass-border); background:rgba(255,255,255,0.05); color:#fff;">
            </div>

            <div style="background: rgba(255,255,255,0.02); padding: 20px; border-radius: 12px; border:1px solid var(--glass-border);">
                <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                    <span style="font-size: 14px; color: var(--muted); font-weight: 600;">Subtotal</span>
                    <span id="cartSubtotal" style="font-weight: 700; color: var(--text);">₵0.00</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 16px; font-weight: 800; color: var(--text);">ORDER TOTAL</span>
                    <span id="cartGrandTotal" style="font-size: 24px; font-weight: 900; color: var(--brand);">₵0.00</span>
                </div>
            </div>

            <button class="btn btn-brand" onclick="makeSale()" style="width: 100%; justify-content: center; padding: 18px; margin-top: 20px; font-size: 16px; font-weight: 800; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);">
                Complete Transaction →
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {

    let cart = [];
    const searchInput = document.getElementById("search");
    const productResult = document.getElementById("product_result");
    const cartContainer = document.getElementById("cart_items_container");
    const subtotalEl = document.getElementById("cartSubtotal");
    const totalEl = document.getElementById("cartGrandTotal");

    // Setting the date
    const now = new Date();
    document.getElementById("currentDate").innerText = now.toLocaleDateString("en-US", { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });

    // ===== LIVE SEARCH =====
    searchInput.addEventListener("input", function() {
        const term = this.value.trim();
        if(!term){
            productResult.innerHTML = "<tr><td colspan='4' style='padding:40px; text-align:center; color:var(--muted); opacity:0.7;'>Start typing to search products...</td></tr>";
            return;
        }

        fetch("<?= BASE_URL ?>api/fetch_products_sales.php?term=" + encodeURIComponent(term))
        .then(res => res.json())
        .then(products => {
            let html = "";
            if(products.length > 0){
                products.forEach(p => {
                    const lowStockClass = p.product_stock < 5 ? "color: var(--danger); font-weight: 800;" : "color: #10b981; font-weight: 800;";
                    html += `<tr style="border-bottom: 1px solid var(--glass-border); transition: all 0.2s hover { background: rgba(255,255,255,0.02); }">
                        <td style="padding: 15px;">
                            <div style="font-weight: 700; color: var(--text);">${p.product_name}</div>
                            <div style="font-size: 11px; color: var(--muted);">ID: #${p.product_id}</div>
                        </td>
                        <td style="padding: 15px; text-align: center;">
                            <span style="${lowStockClass}">${p.product_stock}</span>
                        </td>
                        <td style="padding: 15px; text-align: center; font-weight: 700;">₵${parseFloat(p.product_price).toFixed(2)}</td>
                        <td style="padding: 15px; text-align: right;">
                            <button class="btn btn-brand" style="padding: 6px 12px; font-size: 11px; border-radius: 8px;" onclick="addToCart(${p.product_id},'${p.product_name.replace(/'/g,"\\'")}',${p.product_price},${p.product_stock})">Add Items</button>
                        </td>
                    </tr>`;
                });
            } else {
                html = "<tr><td colspan='4' style='padding: 30px; text-align: center; opacity: 0.6;'>No results found</td></tr>";
            }
            productResult.innerHTML = html;
        });
    });

    // ===== CART FUNCTIONS =====
    window.addToCart = function(id,name,price,stock){
        let existing = cart.find(item => item.id === id);
        if(existing){
            if(existing.qty < stock){
                existing.qty++;
                existing.total = existing.qty * existing.price;
            }else{
                Swal.fire({ icon: 'warning', title: 'Stock Limit', text: 'Stock limit reached for ' + name });
            }
        }else{
            if(stock > 0){
                cart.push({id,name,price,qty:1,total:price,stock});
            }else{
                Swal.fire({ icon: 'error', title: 'Out of Stock', text: name + ' is currently out of stock!' });
            }
        }
        displayCart();
    };

    window.changeQty = function(index,value){
        let qty = parseInt(value);
        if(isNaN(qty) || qty < 1) qty = 1;
        if(qty > cart[index].stock) {
            qty = cart[index].stock;
            Swal.fire({ icon: 'warning', title: 'Stock Limit', text: 'Only ' + cart[index].stock + ' units are available.' });
        }
        cart[index].qty = qty;
        cart[index].total = qty * cart[index].price;
        displayCart();
    };

    window.removeItem = function(index){
        cart.splice(index,1);
        displayCart();
    };

    function displayCart(){
        if(cart.length === 0){
            cartContainer.innerHTML = "<div style='text-align: center; padding: 30px; color: var(--muted); font-style: italic;'>Your cart is empty</div>";
            subtotalEl.innerText = "₵0.00";
            totalEl.innerText = "₵0.00";
            return;
        }

        let html = "";
        let grandTotal = 0;

        cart.forEach((item,index)=>{
            grandTotal += item.total;
            html += `
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; background: rgba(255,255,255,0.02); border: 1px solid var(--glass-border); padding: 12px; border-radius: 12px;">
                    <div style="flex: 1;">
                        <div style="font-weight: 700; color: var(--text); font-size: 14px;">${item.name}</div>
                        <div style="font-size: 11px; color: var(--muted);">Unit: ₵${item.price.toFixed(2)}</div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <input type="number" min="1" max="${item.stock}" value="${item.qty}" onchange="changeQty(${index},this.value)" style="width: 60px; padding: 5px; border: 1px solid var(--glass-border); background:rgba(0,0,0,0.2); color:#fff; border-radius: 6px; text-align: center; font-weight: 700;">
                        <button onclick="removeItem(${index})" style="background: none; border: none; cursor: pointer; color: var(--danger); font-size: 16px; display: flex; align-items: center; justify-content: center;">🗑️</button>
                    </div>
                </div>`;
        });

        cartContainer.innerHTML = html;
        subtotalEl.innerText = "₵" + grandTotal.toFixed(2);
        totalEl.innerText = "₵" + grandTotal.toFixed(2);
    }

    window.clearCart = function(){
        cart = [];
        displayCart();
    };

    window.makeSale = function(){
        if(cart.length === 0){
            Swal.fire({ icon: 'info', title: 'Empty Cart', text: 'Please add items to the cart.' });
            return;
        }

        Swal.fire({
            title: 'Complete Payment?',
            text: "Finalize this transaction for " + totalEl.innerText + "?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Finalize',
            cancelButtonText: 'Wait'
        }).then((result) => {
            if (result.isConfirmed) {
                let seller = "<?= $_SESSION['username'] ?>";
                let customerInput = document.getElementById("customer_name").value.trim();
                let customer = customerInput !== "" ? customerInput : "Walk-in Customer";

                fetch("<?= BASE_URL ?>api/Save_sale.php",{
                    method:"POST",
                    headers:{"Content-Type":"application/json"},
                    body:JSON.stringify({ seller: seller, customer: customer, items: cart })
                })
                .then(res=>{
                    if(!res.ok) throw new Error("Server Error");
                    return res.json();
                })
                .then(data=>{
                    if(data.status === "success" && data.sale_id){
                        Swal.fire({ icon: 'success', title: 'Sale Success!', text: 'Order ID: #' + data.sale_id, timer: 2000, showConfirmButton: false }).then(() => {
                            window.open("print_receipt.php?sale_id="+data.sale_id,"_blank");
                            clearCart();
                            searchInput.value="";
                            document.getElementById("customer_name").value = "";
                            productResult.innerHTML="<tr><td colspan='4' style='padding:40px; text-align:center; color:var(--muted); opacity:0.7;'>Start typing to search products...</td></tr>";
                        });
                    }else{
                        Swal.fire({ icon: 'error', title: 'Failure', text: (data.message || "Failed to save sale.") });
                    }
                })
                .catch(err => {
                    Swal.fire({ icon: 'error', title: 'Network Error', text: err.message });
                });
            }
        });
    };
});
</script>

<?php
include __DIR__ . "/../../includes/footer.php";
?>