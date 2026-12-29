const root = document.querySelector('#pos-app');
if (root) {
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const cartNode = document.querySelector('#cart-items');
    const emptyNode = document.querySelector('#cart-empty');
    const errorNode = document.querySelector('#checkout-error');
    const discountInput = document.querySelector('#discount');
    const taxInput = document.querySelector('#tax');
    const paidInput = document.querySelector('#paid-amount');
    const paymentType = document.querySelector('#payment-type');
    const customerName = document.querySelector('#customer-name');
    const customerPhone = document.querySelector('#customer-phone');
    const paymentBalance = document.querySelector('#payment-balance');
    let subtotal = 0;
    let cart = [];
    let searchTimer;

    const money = (value) => `৳ ${Number(value).toFixed(2)}`;
    const send = async (url, method = 'GET', body = null) => {
        const options = { method, headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf } };
        if (body instanceof FormData) options.body = body;
        else if (body !== null) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(body);
        }
        const response = await fetch(url, options);
        const data = await response.json();
        if (!response.ok) throw new Error(data.message || data.errors && Object.values(data.errors).flat().join(' ') || 'Request failed. Please try again.');
        return data;
    };

    const renderCart = () => {
        cartNode.replaceChildren();
        emptyNode.classList.toggle('hidden', cart.length > 0);
        for (const item of cart) {
            const row = document.createElement('div');
            row.className = 'flex items-center gap-3 py-4';
            const details = document.createElement('div');
            details.className = 'min-w-0 flex-1';
            const name = document.createElement('p');
            name.className = 'truncate text-sm font-semibold';
            name.textContent = item.brand_name;
            const meta = document.createElement('p');
            meta.className = 'text-xs text-slate-500';
            meta.textContent = `${item.generic_name} · ${item.strength} · ${item.batch_no}`;
            details.append(name, meta);
            const batchPicker = document.createElement('select');
            batchPicker.className = 'mt-1 hidden max-w-48 !px-2 !py-1 text-xs';
            batchPicker.setAttribute('aria-label', `Choose batch for ${item.brand_name}`);
            const batchButton = document.createElement('button');
            batchButton.type = 'button';
            batchButton.className = 'mt-1 block text-xs font-medium text-cyan-700 hover:text-cyan-900 dark:text-cyan-300';
            batchButton.textContent = 'Change batch';
            batchButton.addEventListener('click', async () => {
                if (!batchPicker.options.length) {
                    try {
                        const batches = await send(`${root.dataset.searchUrl}/${item.medicine_id}/batches`);
                        for (const batch of batches) {
                            const option = document.createElement('option');
                            option.value = batch.id;
                            option.textContent = `${batch.batch_no} · ${batch.expiry_date} · ${Number(batch.stock_qty)} left · ${money(batch.mrp)}`;
                            option.selected = Number(batch.id) === Number(item.batch_id);
                            batchPicker.append(option);
                        }
                    } catch (error) {
                        showError(error.message);
                        return;
                    }
                }
                batchPicker.classList.toggle('hidden');
            });
            batchPicker.addEventListener('change', async () => {
                try {
                    cart = await send(root.dataset.updateUrl, 'PUT', {
                        medicine_id: item.medicine_id,
                        batch_id: Number(batchPicker.value),
                        quantity: item.quantity,
                    });
                    renderCart();
                } catch (error) {
                    showError(error.message);
                    await refreshCart();
                }
            });
            details.append(batchButton, batchPicker);

            const quantity = document.createElement('input');
            quantity.type = 'number';
            quantity.min = '0.001';
            quantity.step = '1';
            quantity.value = item.quantity;
            quantity.className = 'w-20 text-center';
            quantity.setAttribute('aria-label', `Quantity for ${item.brand_name}`);
            quantity.addEventListener('change', async () => {
                try {
                    cart = await send(root.dataset.updateUrl, 'PUT', {
                        medicine_id: item.medicine_id,
                        batch_id: item.batch_id,
                        quantity: Number(quantity.value),
                    });
                    renderCart();
                } catch (error) {
                    showError(error.message);
                    await refreshCart();
                }
            });

            const total = document.createElement('span');
            total.className = 'w-24 text-right text-sm font-semibold';
            total.textContent = money(item.quantity * item.unit_price);
            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'px-1 text-lg text-slate-400 hover:text-rose-600';
            remove.textContent = '×';
            remove.setAttribute('aria-label', `Remove ${item.brand_name}`);
            remove.addEventListener('click', async () => {
                try {
                    cart = await send(root.dataset.removeUrl, 'DELETE', { medicine_id: item.medicine_id });
                    renderCart();
                } catch (error) {
                    showError(error.message);
                }
            });
            row.append(details, quantity, total, remove);
            cartNode.append(row);
        }

        subtotal = cart.reduce((sum, item) => sum + item.quantity * item.unit_price, 0);
        document.querySelector('#subtotal').textContent = money(subtotal);
        const total = Math.max(0, subtotal - Number(discountInput.value || 0) + Number(taxInput.value || 0));
        document.querySelector('#grand-total').textContent = money(total);
        if (paidInput.dataset.manuallyEdited !== 'true') {
            paidInput.value = paymentType.value === 'Due' ? '0' : total.toFixed(2);
        }
        renderPaymentBalance(total);
        document.querySelector('#checkout-button').disabled = cart.length === 0;
    };

    const renderPaymentBalance = (total) => {
        const amount = Number(paidInput.value || 0);
        if (paymentType.value === 'Due') {
            const balance = Math.max(0, total - amount);
            paymentBalance.textContent = balance > 0
                ? `Outstanding due after this payment: ${money(balance)}.`
                : 'No outstanding balance remains.';
            paymentBalance.className = 'text-xs text-amber-700 dark:text-amber-300';
        } else {
            const change = Math.max(0, amount - total);
            paymentBalance.textContent = amount < total
                ? `Still to collect: ${money(total - amount)}.`
                : `Change to return: ${money(change)}.`;
            paymentBalance.className = 'text-xs text-slate-500';
        }
    };

    const updateCustomerRequirement = () => {
        const isDue = paymentType.value === 'Due';
        customerName.required = false;
        customerPhone.required = false;
        customerName.placeholder = isDue ? 'Name or phone required for due' : 'Optional';
        customerPhone.placeholder = isDue ? 'Phone or name required for due' : 'Optional';
        document.querySelector('#customer-help').textContent = isDue
            ? 'A due sale needs at least a customer name or phone number.'
            : 'For a due sale, enter a customer name or phone so the outstanding balance can be identified.';
    };

    const showError = (message) => {
        errorNode.textContent = message;
        errorNode.classList.remove('hidden');
    };
    const refreshCart = async () => {
        cart = await send(root.dataset.cartUrl);
        renderCart();
    };
    const addMedicine = async (medicineId) => {
        try {
            cart = await send(root.dataset.addUrl, 'POST', { medicine_id: Number(medicineId), quantity: 1 });
            errorNode.classList.add('hidden');
            renderCart();
        } catch (error) {
            showError(error.message);
        }
    };

    document.querySelector('#search-results').addEventListener('click', (event) => {
        const button = event.target.closest('[data-medicine-id]');
        if (button) addMedicine(button.dataset.medicineId);
    });

    const search = document.querySelector('#medicine-search');
    search.addEventListener('input', () => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(async () => {
            const query = search.value.trim();
            if (!query) return;
            try {
                const results = await send(`${root.dataset.searchUrl}?q=${encodeURIComponent(query)}`);
                const node = document.querySelector('#search-results');
                node.replaceChildren();
                for (const medicine of results) {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.dataset.medicineId = medicine.id;
                    button.className = 'medicine-result flex items-center justify-between rounded-xl border border-slate-200 p-3 text-left hover:border-emerald-400 hover:bg-emerald-50/50 dark:border-slate-800 dark:hover:bg-emerald-950/30';
                    const label = document.createElement('span');
                    const name = document.createElement('span');
                    name.className = 'block text-sm font-semibold';
                    name.textContent = medicine.brand_name;
                    const meta = document.createElement('span');
                    meta.className = 'block text-xs text-slate-500';
                    meta.textContent = `${medicine.generic_name} · ${medicine.strength} · Stock ${Number(medicine.available_stock || 0)}`;
                    label.append(name, meta);
                    const plus = document.createElement('span');
                    plus.className = 'ml-2 text-emerald-600';
                    plus.textContent = '＋';
                    button.append(label, plus);
                    node.append(button);
                }
            } catch (error) {
                showError(error.message);
            }
        }, 180);
    });
    search.addEventListener('keydown', async (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            clearTimeout(searchTimer);
            try {
                const results = await send(`${root.dataset.searchUrl}?q=${encodeURIComponent(search.value.trim())}`);
                const match = results.find((medicine) => medicine.barcode === search.value.trim()) || results[0];
                if (match) await addMedicine(match.id);
            } catch (error) {
                showError(error.message);
            }
        }
    });

    discountInput.addEventListener('input', renderCart);
    taxInput.addEventListener('input', renderCart);
    paidInput.addEventListener('input', () => {
        paidInput.dataset.manuallyEdited = 'true';
        renderPaymentBalance(Math.max(0, subtotal - Number(discountInput.value || 0) + Number(taxInput.value || 0)));
    });
    paymentType.addEventListener('change', () => {
        paidInput.dataset.manuallyEdited = 'false';
        updateCustomerRequirement();
        renderCart();
    });
    updateCustomerRequirement();
    document.querySelector('#clear-cart').addEventListener('click', async () => {
        try {
            cart = await send(root.dataset.clearUrl, 'DELETE');
            renderCart();
        } catch (error) {
            showError(error.message);
        }
    });

    document.querySelector('#checkout-form').addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!cart.length) return;
        const form = new FormData(event.currentTarget);
        form.append('shift_id', root.dataset.shiftId);
        form.append('discount', discountInput.value || '0');
        form.append('tax', taxInput.value || '0');
        cart.forEach((item, index) => {
            form.append(`items[${index}][medicine_id]`, item.medicine_id);
            form.append(`items[${index}][batch_id]`, item.batch_id);
            form.append(`items[${index}][quantity]`, item.quantity);
        });
        const button = document.querySelector('#checkout-button');
        button.disabled = true;
        button.textContent = 'Processing…';
        try {
            const result = await send(root.dataset.checkoutUrl, 'POST', form);
            window.location.assign(result.receipt_url);
        } catch (error) {
            showError(error.message);
            button.disabled = false;
            button.textContent = 'Complete sale';
        }
    });

    refreshCart().catch((error) => showError(error.message));
}
