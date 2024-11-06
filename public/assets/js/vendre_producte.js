document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.venta-checkbox');

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function(e) {
            if (e.target.checked) {
                const productId = e.target.dataset.productId;
                const productName = e.target.dataset.productName;
                showPopup(productId, productName);
            }
        });
    });

    document.addEventListener('click', function(event) {
        if (event.target.classList.contains('popup-close') || event.target.closest('.popup-close')) {
            hidePopup();
        } else if (event.target.classList.contains('popup-si')) {
            showUsersList(event.target.dataset.productId);
        } else if (event.target.classList.contains('popup-no')) {
            showDniNameFields(event.target.dataset.productId);
        } else if (event.target.classList.contains('popup-submit')) {
            submitForm(event.target.dataset.productId);
        }
    });
});

function showPopup(productId, productName) {
    const popup = document.getElementById('product-popup');
    const popupContent = popup.querySelector('.popup-content');
    popupContent.innerHTML = `
        <button class="popup-close"><i class="fas fa-times"></i></button>
        <h3>${productName}</h3>
        <p>Usuari registrat a la base de dades</p>
        <button class="popup-si" data-product-id="${productId}">Sí</button>
        <button class="popup-no" data-product-id="${productId}">No</button>
    `;
    popup.style.display = 'flex';
}

function hidePopup() {
    document.getElementById('product-popup').style.display = 'none';
}

function showUsersList(productId) {
    const popupContent = document.querySelector('.popup-content');
    popupContent.innerHTML = `
        <button class="popup-close"><i class="fas fa-times"></i></button>
        <h4>Selecciona un usuari:</h4>
        <ul>
            <!-- TODO: Añadir usuarios de la base de datos aquí -->
            <li>Venedor 1</li>
            <li>Venedor 2</li>
        </ul>
    `;
}

function showDniNameFields(productId) {
    const popupContent = document.querySelector('.popup-content');
    popupContent.innerHTML = `
        <button class="popup-close"><i class="fas fa-times"></i></button>
        <div class="form-group">
            <label for="dni">DNI</label>
            <input type="text" id="dni" name="dni" required>
        </div>
        <div class="form-group">
            <label for="name">Nom</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="import">Import</label>
            <input type="text" id="import" name="import" required>
        </div>
        <button type="button" class="popup-submit" data-product-id="${productId}">Enviar</button>
    `;
}

function submitForm(productId) {
    const dni = document.getElementById('dni').value;
    const name = document.getElementById('name').value;
    const importe = document.getElementById('import').value;

    if (dni && name && importe) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = ''; // Deberías poner la URL de tu endpoint aquí

        const productIdInput = document.createElement('input');
        productIdInput.type = 'hidden';
        productIdInput.name = 'productId';
        productIdInput.value = productId;
        form.appendChild(productIdInput);

        const dniInput = document.createElement('input');
        dniInput.type = 'hidden';
        dniInput.name = 'dni';
        dniInput.value = dni;
        form.appendChild(dniInput);

        const nameInput = document.createElement('input');
        nameInput.type = 'hidden';
        nameInput.name = 'name';
        nameInput.value = name;
        form.appendChild(nameInput);

        const importeInput = document.createElement('input');
        importeInput.type = 'hidden';
        importeInput.name = 'import';
        importeInput.value = importe;
        form.appendChild(importeInput);

        document.body.appendChild(form);
        form.submit();
    } else {
        alert('Por favor completa todos los campos.');
    }
}