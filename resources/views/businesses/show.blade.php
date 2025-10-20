@extends('layouts.app')
@section('title', 'Detalle del Negocio')
@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Detalle del Negocio</div>
            <div class="card-body" id="businessDetail">
                <!-- Se cargará dinámicamente -->
            </div>
            <div class="modal fade" id="editDescriptionModal" tabindex="-1" aria-labelledby="editDescriptionModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editDescriptionModalLabel">Editar Descripción</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="editDescriptionForm">
                                <input type="hidden" id="editImageId">
                                <div class="mb-3">
                                    <label for="editDescription" class="form-label">Descripción</label>
                                    <textarea class="form-control" id="editDescription" rows="3"></textarea>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-primary" id="saveDescription">Guardar Cambios</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="editBusinessModal" tabindex="-1" aria-labelledby="editBusinessModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editBusinessModalLabel">Editar Negocio</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
    <form id="editBusinessForm">
        <div class="mb-3">
            <label for="editBusinessName" class="form-label">Nombre del Negocio</label>
            <input type="text" class="form-control" id="editBusinessName" required>
        </div>
        <div class="mb-3">
            <label for="editBusinessDescription" class="form-label">Descripción</label>
            <textarea class="form-control" id="editBusinessDescription" rows="3"></textarea>
        </div>
                    <div class="mb-3">
                        <label for="editAddress" class="form-label">Dirección</label>
                        <input type="text" class="form-control" id="editAddress" required>
                        <div id="editAddressSuggestions" class="list-group" style="display: none; position: absolute; z-index: 1000; width: 100%;"></div>
                    </div>
                    <div class="mb-3">
                        <label for="editLatitude" class="form-label">Latitud</label>
                        <input type="text" class="form-control" id="editLatitude" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="editLongitude" class="form-label">Longitud</label>
                        <input type="text" class="form-control" id="editLongitude" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="editCategories" class="form-label">Categorías</label>
                        <select class="form-select" id="editCategories" multiple required>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ubicación en el Mapa</label>
                        <div id="editMap" style="height: 400px; width: 100%;"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" id="saveBusinessChanges">Guardar Cambios</button>
            </div>
        </div>
    </div>
</div>


        </div>
        <div class="card mt-3">
            <div class="card-header">Imágenes del Negocio</div>
            <div class="card-body">
                <div id="businessImages" class="row">
                    <!-- Se cargarán dinámicamente -->
                </div>
                <div class="mt-3">
                    <h5>Subir Nueva Imagen</h5>
                    <form id="uploadImageForm" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="image" class="form-label">Seleccionar Imagen (Máx. 1MB)</label>
                            <input class="form-control" type="file" id="image" accept="image/*" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="isPrimary">
                            <label class="form-check-label" for="isPrimary">Imagen Principal</label>
                        </div>
                        <div class="mb-3">
                            <label for="imageDescription" class="form-label">Descripción (opcional)</label>
                            <input type="text" class="form-control" id="imageDescription">
                        </div>
                        <button type="submit" class="btn btn-primary">Subir Imagen</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Acciones</div>
            <div class="card-body">
                <a href="#" id="editBusinessButton" class="btn btn-warning">Editar</a>
                <button id="deleteBusinessButton" class="btn btn-danger">Eliminar</button>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
const API_URL = 'https://chivimarket.arumasoft.com/api';

// Agregar evento al botón "Editar"
// Agregar evento al botón "Editar"
// Agregar evento al botón "Editar"
document.getElementById('editBusinessButton').addEventListener('click', async function() {
    const token = localStorage.getItem('token');
    const businessId = window.location.pathname.split('/').pop();

    try {
        const response = await fetch(`${API_URL}/businesses/${businessId}`, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json',
            }
        });

        const business = await response.json();

        // Cargar datos del negocio en el modal
        document.getElementById('editBusinessName').value = business.name;
        document.getElementById('editBusinessDescription').value = business.description || '';
        document.getElementById('editAddress').value = business.address;
        document.getElementById('editLatitude').value = business.latitude || '';
        document.getElementById('editLongitude').value = business.longitude || '';

        // Cargar categorías
        await loadEditCategories(business.categories);

        // Inicializar el mapa de edición
        initEditMap(business.latitude, business.longitude);

        // Mostrar el modal
        const modal = new bootstrap.Modal(document.getElementById('editBusinessModal'));
        modal.show();
    } catch (error) {
        console.error('Error al cargar datos del negocio:', error);
        alert('Error al cargar datos del negocio');
    }
});

// Guardar cambios del negocio
document.getElementById('saveBusinessChanges').addEventListener('click', async function() {
    const token = localStorage.getItem('token');
    const businessId = window.location.pathname.split('/').pop();
    const name = document.getElementById('editBusinessName').value;
    const description = document.getElementById('editBusinessDescription').value;
    const address = document.getElementById('editAddress').value;
    const latitude = document.getElementById('editLatitude').value;
    const longitude = document.getElementById('editLongitude').value;
    const categories = Array.from(document.getElementById('editCategories').selectedOptions).map(option => option.value);

    try {
        const response = await fetch(`${API_URL}/businesses/${businessId}`, {
            method: 'PUT',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ name, description, address, latitude, longitude, categories })
        });

        const data = await response.json();

        if (response.ok) {
            alert('Negocio actualizado correctamente');
            const modal = bootstrap.Modal.getInstance(document.getElementById('editBusinessModal'));
            modal.hide();
            loadBusinessDetail(); // Recargar los detalles del negocio
        } else {
            alert(data.message || 'Error al actualizar el negocio');
        }
    } catch (error) {
        console.error('Error al actualizar negocio:', error);
        alert('Error de conexión');
    }
});


// Cargar categorías en el modal de edición
async function loadEditCategories(selectedCategories) {
    try {
        const response = await fetch(`${API_URL}/business-categories`);
        const categories = await response.json();
        const select = document.getElementById('editCategories');
        select.innerHTML = '';

        categories.forEach(category => {
            const option = document.createElement('option');
            option.value = category.id;
            option.textContent = category.name;
            if (selectedCategories && selectedCategories.some(cat => cat.id === category.id)) {
                option.selected = true;
            }
            select.appendChild(option);
        });
    } catch (error) {
        console.error('Error al cargar categorías:', error);
        alert('Error al cargar categorías');
    }
}

let editMap = null;
let editMarker = null;
// Inicializar el mapa de edición
// Inicializar el mapa de edición
function initEditMap(latitude, longitude) {
    const lat = latitude ? parseFloat(latitude) : -35.0;
    const lng = longitude ? parseFloat(longitude) : -60.0;

    // Destruir el mapa anterior si existe
    if (editMap) {
        editMap.setTarget(null);
        editMap = null;
    }

    // Crear el nuevo mapa
    editMap = new ol.Map({
        target: 'editMap',
        layers: [
            new ol.layer.Tile({
                source: new ol.source.OSM()
            })
        ],
        view: new ol.View({
            center: ol.proj.fromLonLat([lng, lat]),
            zoom: 16
        })
    });

    editMarker = new ol.Feature({
        geometry: new ol.geom.Point(ol.proj.fromLonLat([lng, lat]))
    });

    const markerStyle = new ol.style.Style({
        image: new ol.style.Icon({
            anchor: [0.5, 1],
            src: 'https://openlayers.org/en/latest/examples/data/icon.png'
        })
    });

    editMarker.setStyle(markerStyle);
    const vectorSource = new ol.source.Vector({ features: [editMarker] });
    const vectorLayer = new ol.layer.Vector({ source: vectorSource });
    editMap.addLayer(vectorLayer);

    editMap.on('click', function(evt) {
        const coord = ol.proj.toLonLat(evt.coordinate);
        document.getElementById('editLatitude').value = coord[1].toFixed(6);
        document.getElementById('editLongitude').value = coord[0].toFixed(6);
        editMarker.getGeometry().setCoordinates(evt.coordinate);
    });
}

// Autocompletado de direcciones en el modal de edición
document.getElementById('editAddress').addEventListener('input', async function() {
    const input = this.value.trim();
    const suggestionsContainer = document.getElementById('editAddressSuggestions');
    if (input.length < 3) {
        suggestionsContainer.style.display = 'none';
        return;
    }
    try {
        const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(input)}&limit=5`);
        const data = await response.json();
        if (data.length > 0) {
            suggestionsContainer.innerHTML = '';
            data.forEach(item => {
                const suggestion = document.createElement('div');
                suggestion.className = 'list-group-item list-group-item-action';
                suggestion.textContent = item.display_name;
                suggestion.addEventListener('click', () => {
                    document.getElementById('editAddress').value = item.display_name;
                    document.getElementById('editLatitude').value = item.lat;
                    document.getElementById('editLongitude').value = item.lon;
                    suggestionsContainer.style.display = 'none';
                    const newCoord = ol.proj.fromLonLat([parseFloat(item.lon), parseFloat(item.lat)]);
                    editMarker.getGeometry().setCoordinates(newCoord);
                    editMap.getView().setCenter(newCoord);
                    editMap.getView().setZoom(16);
                });
                suggestionsContainer.appendChild(suggestion);
            });
            suggestionsContainer.style.display = 'block';
        } else {
            suggestionsContainer.style.display = 'none';
        }
    } catch (error) {
        console.error('Error al buscar direcciones:', error);
        suggestionsContainer.style.display = 'none';
    }
});

// Ocultar sugerencias al hacer clic fuera
document.addEventListener('click', function(e) {
    if (e.target.id !== 'editAddress') {
        document.getElementById('editAddressSuggestions').style.display = 'none';
    }
});
// Guardar cambios del negocio
document.getElementById('saveBusinessChanges').addEventListener('click', async function() {
    const token = localStorage.getItem('token');
    const businessId = window.location.pathname.split('/').pop();

    const name = document.getElementById('editName').value;
    const description = document.getElementById('editDescription').value;
    const address = document.getElementById('editAddress').value;
    const latitude = document.getElementById('editLatitude').value;
    const longitude = document.getElementById('editLongitude').value;
    const categories = Array.from(document.getElementById('editCategories').selectedOptions).map(option => option.value);

    try {
        const response = await fetch(`${API_URL}/businesses/${businessId}`, {
            method: 'PUT',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ name, description, address, latitude, longitude, categories })
        });

        const data = await response.json();

        if (response.ok) {
            alert('Negocio actualizado correctamente');
            const modal = bootstrap.Modal.getInstance(document.getElementById('editBusinessModal'));
            modal.hide();
            loadBusinessDetail(); // Recargar los detalles del negocio
        } else {
            alert(data.message || 'Error al actualizar el negocio');
        }
    } catch (error) {
        console.error('Error al actualizar negocio:', error);
        alert('Error de conexión');
    }
});

// Guardar descripción editada
document.getElementById('saveDescription').addEventListener('click', async function() {
    const token = localStorage.getItem('token');
    const businessId = window.location.pathname.split('/').pop();
    const imageId = document.getElementById('editImageId').value;
    const newDescription = document.getElementById('editDescription').value;

    try {
        const response = await fetch(`${API_URL}/businesses/${businessId}/images/${imageId}`, {
            method: 'PATCH',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ description: newDescription })
        });

        if (response.ok) {
            const data = await response.json();
            document.getElementById(`description-${imageId}`).textContent = data.description;
            const modal = bootstrap.Modal.getInstance(document.getElementById('editDescriptionModal'));
            modal.hide();
        } else {
            const errorData = await response.json();
            alert(errorData.message || 'Error al actualizar la descripción');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error de conexión al actualizar la descripción');
    }
});


async function loadBusinessDetail() {
    const token = localStorage.getItem('token');
    const businessId = window.location.pathname.split('/').pop();
    try {
        const response = await fetch(`${API_URL}/businesses/${businessId}`, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json',
            }
        });
        const business = await response.json();
        const container = document.getElementById('businessDetail');
        container.innerHTML = `
        <h3>${business.name}</h3>
        <p>${business.description || 'Sin descripción'}</p>
        <p><strong>Dirección:</strong> ${business.address}</p>
        <p><strong>Categorías:</strong> ${business.categories.map(c => c.name).join(', ')}</p>
        `;

        // Cargar imágenes del negocio
        loadBusinessImages(businessId, token);

    } catch (error) {
        console.error('Error:', error);
    }
}

async function loadBusinessImages(businessId, token) {
    try {
        const response = await fetch(`${API_URL}/businesses/${businessId}`, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json',
            }
        });

        const business = await response.json();
        const imagesContainer = document.getElementById('businessImages');

        if (business.images && business.images.length > 0) {
            let html = '';
            business.images.forEach(image => {
                // Construir la URL de la imagen correctamente
                const imageUrl = `https://chivimarket.arumasoft.com/${image.url}`;
                html += `
                <div class="col-md-6 mb-3">
                    <div class="card">
                        <img src="${imageUrl}" class="card-img-top" alt="${image.description || 'Imagen del negocio'}" style="height: 150px; object-fit: cover;">
                        <div class="card-body">
                            <p class="card-text" id="description-${image.id}">${image.description || 'Sin descripción'}</p>
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-danger btn-sm delete-image" data-image-id="${image.id}">Eliminar</button>
                                <button class="btn btn-info btn-sm edit-description" data-image-id="${image.id}" data-bs-toggle="modal" data-bs-target="#editDescriptionModal">Editar Descripción</button>
                            </div>
                        </div>
                    </div>
                </div>
                `;
            });
            imagesContainer.innerHTML = html;

            // Agregar eventos para eliminar y editar imágenes
            document.querySelectorAll('.delete-image').forEach(button => {
                button.addEventListener('click', async function() {
                    const imageId = this.getAttribute('data-image-id');
                    await deleteImage(businessId, imageId, token);
                });
            });

            document.querySelectorAll('.edit-description').forEach(button => {
                button.addEventListener('click', function() {
                    const imageId = this.getAttribute('data-image-id');
                    const currentDescription = document.getElementById(`description-${imageId}`).textContent;
                    document.getElementById('editImageId').value = imageId;
                    document.getElementById('editDescription').value = currentDescription;
                });
            });
        } else {
            imagesContainer.innerHTML = '<p>No hay imágenes subidas para este negocio.</p>';
        }
    } catch (error) {
        console.error('Error al cargar imágenes:', error);
    }
}




async function deleteImage(businessId, imageId, token) {
    if (!confirm('¿Estás seguro de eliminar esta imagen?')) return;

    try {
        const response = await fetch(`${API_URL}/businesses/${businessId}/images/${imageId}`, {
            method: 'DELETE',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json',
            }
        });

        if (response.ok) {
            loadBusinessImages(businessId, token); // Recargar imágenes
        } else {
            alert('Error al eliminar la imagen');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error de conexión al eliminar la imagen');
    }
}

// Subir imagen
// Subir imagen
document.getElementById('uploadImageForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const token = localStorage.getItem('token');
    const businessId = window.location.pathname.split('/').pop();
    const imageInput = document.getElementById('image');
    const isPrimary = document.getElementById('isPrimary').checked;
    const description = document.getElementById('imageDescription').value;

    const formData = new FormData();
    formData.append('image', imageInput.files[0]);
    formData.append('is_primary', isPrimary ? 'true' : 'false'); // Enviar como string explícito
    formData.append('description', description);

    try {
        const response = await fetch(`${API_URL}/businesses/${businessId}/images`, {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json',
            },
            body: formData
        });

        const data = await response.json();

        if (response.ok) {
            alert('Imagen subida correctamente');
            loadBusinessImages(businessId, token);
            imageInput.value = '';
            document.getElementById('isPrimary').checked = false;
            document.getElementById('imageDescription').value = '';
        } else {
            console.error('Error del servidor:', data);
            alert(data.message || 'Error al subir la imagen');
        }
    } catch (error) {
        console.error('Error de conexión:', error);
        alert('Error de conexión al subir la imagen: ' + error.message);
    }
});





// Eliminar negocio
document.getElementById('deleteBusinessButton')?.addEventListener('click', async () => {
    if (!confirm('¿Estás seguro de eliminar este negocio?')) return;
    const token = localStorage.getItem('token');
    const businessId = window.location.pathname.split('/').pop();
    try {
        const response = await fetch(`${API_URL}/businesses/${businessId}`, {
            method: 'DELETE',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json',
            }
        });
        if (response.ok) {
            window.location.href = '/businesses';
        } else {
            alert('Error al eliminar el negocio');
        }
    } catch (error) {
        console.error('Error:', error);
    }
});

document.addEventListener('DOMContentLoaded', loadBusinessDetail);
</script>
@endsection
