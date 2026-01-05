let allMenuItems = [];
let menuList;
let categoryFilters;
let buttons;

document.addEventListener('DOMContentLoaded', () => {
  menuList = document.getElementById('menu-list');
  categoryFilters = document.getElementById('category-filters');

  if (!categoryFilters) {
    console.error('Category filters container not found');
  } else {
    buttons = categoryFilters.querySelectorAll('.category-btn');
    console.log('Category buttons found:', buttons.length);

  // Set initial active button style to "All"
  buttons.forEach(btn => {
    if (btn.getAttribute('data-category').toLowerCase() === 'all') {
      btn.style.backgroundColor = '#e6b621';
      btn.style.color = '#222';
    } else {
      btn.style.backgroundColor = '#ffca28';
      btn.style.color = '#222';
    }
  });

  buttons.forEach(button => {
    console.log('Attaching click listener to button:', button.getAttribute('data-category'));
    button.addEventListener('click', () => {
      console.log('Category button clicked:', button.getAttribute('data-category'));
      // Remove active style from all buttons
      buttons.forEach(btn => {
        btn.style.backgroundColor = '#ffca28';
        btn.style.color = '#222';
      });

      // Set active style to clicked button
      button.style.backgroundColor = '#e6b621';
      button.style.color = '#222';

      const selectedCategory = button.getAttribute('data-category');
      if (selectedCategory.toLowerCase() === 'all') {
        renderMenuItems(allMenuItems);
      } else {
        console.log('Filtering category:', selectedCategory);
        console.log('Menu item categories:', allMenuItems.map(i => i.category));
        const filteredItems = allMenuItems.filter(item => item.category.trim().toLowerCase() === selectedCategory.trim().toLowerCase());
        renderMenuItems(filteredItems);
      }
    });
  });
  }

  // Fetch menu data from get_menu.php
  fetch('get_menu.php')
    .then(response => {
      if (!response.ok) {
        throw new Error('Network response was not ok');
      }
      return response.json();
    })
    .then(menuItems => {
      allMenuItems = menuItems;
      renderCategoryButtons(allMenuItems);
      renderMenuItems(allMenuItems);
    })
    .catch(error => {
      menuList.innerHTML = '<p>Gagal memuat menu. Silakan coba lagi nanti.</p>';
      console.error('Error fetching menu:', error);
    });
});

function renderCategoryButtons(menuItems) {
  if (!categoryFilters) return;

  // Extract unique categories from menu items
  const categories = Array.from(new Set(menuItems.map(item => item.category.trim())));


  // Clear existing buttons
  categoryFilters.innerHTML = '';

  // Create "All" button
  const allBtn = document.createElement('button');
  allBtn.className = 'category-btn';
  allBtn.setAttribute('data-category', 'all');
  allBtn.textContent = 'All';
  allBtn.style.margin = '0 0.5rem';
  allBtn.style.padding = '0.5rem 1rem';
  allBtn.style.borderRadius = '8px';
  allBtn.style.border = 'none';
  allBtn.style.backgroundColor = '#e6b621';
  allBtn.style.color = '#222';
  allBtn.style.fontWeight = '700';
  allBtn.style.cursor = 'pointer';
  categoryFilters.appendChild(allBtn);

  // Create buttons for each category
  categories.forEach(category => {
    const btn = document.createElement('button');
    btn.className = 'category-btn';
    btn.setAttribute('data-category', category);
    btn.textContent = category.charAt(0).toUpperCase() + category.slice(1);
    btn.style.margin = '0 0.5rem';
    btn.style.padding = '0.5rem 1rem';
    btn.style.borderRadius = '8px';
    btn.style.border = 'none';
    btn.style.backgroundColor = '#ffca28';
    btn.style.color = '#222';
    btn.style.fontWeight = '700';
    btn.style.cursor = 'pointer';
    categoryFilters.appendChild(btn);
  });

  // Attach event listeners to buttons
  const buttons = categoryFilters.querySelectorAll('.category-btn');
  buttons.forEach(button => {
    button.addEventListener('click', () => {
      // Remove active style from all buttons
      buttons.forEach(btn => {
        btn.style.backgroundColor = '#ffca28';
        btn.style.color = '#222';
      });

      // Set active style to clicked button
      button.style.backgroundColor = '#e6b621';
      button.style.color = '#222';

      const selectedCategory = button.getAttribute('data-category');
      if (selectedCategory.toLowerCase() === 'all') {
        renderMenuItems(allMenuItems);
      } else {
        const filteredItems = allMenuItems.filter(item => item.category.trim().toLowerCase().replace(/\s+/g, '') === selectedCategory.trim().toLowerCase());
        renderMenuItems(filteredItems);
      }
    });
  });
}
;

function renderMenuItems(items) {
  if (items.length === 0) {
    menuList.innerHTML = '<p>Menu belum tersedia.</p>';
    return;
  }

  menuList.innerHTML = ''; // Clear existing content

  items.forEach(item => {
    const menuItem = document.createElement('div');
    menuItem.className = 'menu-item';

    menuItem.innerHTML = `
      <img src="uploads/${item.image}" alt="Gambar ${item.name}" />
      <h3>${item.name}</h3>
      <p>${item.description}</p>
      <div class="price">Rp ${Number(item.price).toLocaleString('id-ID')}</div>
      <button onclick="addToCart(${item.id}, '${item.name}', ${item.price})">Tambah ke Keranjang</button>
    `;

    menuList.appendChild(menuItem);
  });
}

const cart = [];

function updateCartUI() {
  const cartItemsContainer = document.getElementById('cart-items');
  const totalElement = document.getElementById('total');

  if (cart.length === 0) {
    cartItemsContainer.textContent = 'Belum ada item di keranjang.';
    totalElement.textContent = '0';
    return;
  }

  cartItemsContainer.innerHTML = '';
  let total = 0;

  cart.forEach(item => {
    const div = document.createElement('div');
    div.className = 'cart-item';

    const itemText = document.createElement('span');
    itemText.textContent = `${item.name} x${item.quantity}`;
    div.appendChild(itemText);

    const priceSpan = document.createElement('span');
    priceSpan.textContent = `Rp ${Number(item.price * item.quantity).toLocaleString('id-ID')}`;
    div.appendChild(priceSpan);

    const removeBtn = document.createElement('button');
    removeBtn.textContent = 'x';
    removeBtn.title = 'Remove item';
    removeBtn.style.marginLeft = '10px';
    removeBtn.style.backgroundColor = 'transparent';
    removeBtn.style.color = '#ff4d4d';
    removeBtn.style.border = 'none';
    removeBtn.style.fontWeight = 'bold';
    removeBtn.style.fontSize = '1.2rem';
    removeBtn.style.cursor = 'pointer';
    removeBtn.style.padding = '0 6px';
    removeBtn.style.lineHeight = '1';
    removeBtn.addEventListener('click', () => {
      removeFromCart(item.id);
    });
    div.appendChild(removeBtn);

    cartItemsContainer.appendChild(div);
    total += item.price * item.quantity;
  });

  totalElement.textContent = total.toLocaleString('id-ID');
}

function removeFromCart(id) {
  const index = cart.findIndex(item => item.id === id);
  if (index !== -1) {
    cart.splice(index, 1);
    updateCartUI();
  }
}

function addToCart(id, name, price) {
  const existingItem = cart.find(item => item.id === id);
  if (existingItem) {
    existingItem.quantity += 1;
  } else {
    cart.push({ id, name, price, quantity: 1 });
  }
  updateCartUI();
}

function checkout() {
  const customerNameInput = document.getElementById('customerName');
  const customerName = customerNameInput.value.trim();
  if (!customerName) {
    alert('Mohon masukkan nama pemesan.');
    customerNameInput.focus();
    return;
  }

  const tableNumberInput = document.getElementById('tableNumber');
  const tableNumber = tableNumberInput.value.trim();
  if (!tableNumber) {
    alert('Mohon masukkan nomor meja.');
    tableNumberInput.focus();
    return;
  }
  if (cart.length === 0) {
    alert('Keranjang kosong. Tambahkan item terlebih dahulu.');
    return;
  }

  const orderCode = 'ORD' + Date.now();
  const total = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
  const orderData = {
    code: orderCode,
    customer_name: customerName,
    table: tableNumber,
    total: total,
    status: 'pending',
    items: cart.map(item => ({
      name: item.name,
      price: item.price * item.quantity
    }))
  };

  fetch('submit_order.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify(orderData)
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert(`Pesanan berhasil dikirim. Kode pesanan: ${data.code}`);
        cart.length = 0; // Clear cart
        updateCartUI();
        tableNumberInput.value = '';
        customerNameInput.value = '';
        document.getElementById('invoice').textContent = '';
      } else {
        alert('Gagal mengirim pesanan. Silakan coba lagi.');
      }
    })
    .catch(error => {
      console.error('Error submitting order:', error);
      alert('Terjadi kesalahan saat mengirim pesanan.');
    });
}
