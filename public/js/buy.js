//モーダル内に購入数量を表示する
const quantityInput = document.getElementById('quantity');
const confirmQuantity = document.getElementById('confirmQuantity');

const purchaseModal = document.getElementById('purchaseModal');


purchaseModal.addEventListener('show.bs.modal', function () {
    confirmQuantity.textContent = quantityInput.value;
});