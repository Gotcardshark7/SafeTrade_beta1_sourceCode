let seeMySales = document.querySelector('#seeMySales');
let addSales = document.querySelector('#addItemSales');
let editSales = document.querySelector('#editSales'); 

let showSalesMenu = () => {
	if (seeMySales.style.display = 'none') {
		seeMySales.style.display = 'block';
		addSales.style.display = 'none';
		editSales.style.display = 'none';
		// al mostrar la sección, traer todos los items del usuario
		fetchMySales('all');
	}
}

let showaddSalesMenu = () => {
	if (addSales.style.display = 'none') {
		addSales.style.display = 'block';
		seeMySales.style.display = 'none';
		editSales.style.display = 'none';
	}
}

let showEditSalesMenu = () => {
	if (editSales.style.display = 'none') {
		editSales.style.display = 'block';
		seeMySales.style.display = 'none';
		addSales.style.display = 'none';
	}
}
let inputForImg = document.querySelector('#inputForImg');
let imgForInput = document.querySelector('#imgFI');
inputForImg.addEventListener('change', (xInput) => {
	let fileInput = xInput.target.files[0];
	if (fileInput) {
		readerFiles = new FileReader();
			readerFiles.onload = (fileLoaded) => {
				imgForInput.src = fileLoaded.target.result;
				imgForInput.style.display = 'block';
			}
			readerFiles.readAsDataURL(fileInput);
	} else {
		imgForInput.style.display = 'none';
	}
});

			// save changes from modal
			$('#saveEditArticleBtn').off('click').on('click', function () {
				let formEl = document.getElementById('editArticleForm');
				let fd = new FormData(formEl);
				$.ajax({
					url: '../includes/updateArticle.php',
					method: 'POST',
					data: fd,
					processData: false,
					contentType: false,
					dataType: 'json',
					success: function (r) {
						if (r && r.success) {
							alert('Article updated');
							var editModalEl = document.getElementById('editArticleModal');
							var editModal = bootstrap.Modal.getInstance(editModalEl);
							if (editModal) editModal.hide();
							fetchEditItems('all');
						} else {
							alert('Update failed: ' + (r.messages ? r.messages.join(' - ') : 'unknown'));
						}
					},
					error: function () { alert('Update request failed'); }
				});
			});

let formCreatedAddItem = document.querySelector('#creaAddItemms');
formCreatedAddItem.addEventListener('submit', function (event) {
	event.preventDefault();
});

let showResponse = document.getElementById('responseAjax');
showResponse.classList.add('mb-5');
let responseText = document.createElement('h4');
responseText.classList.add('text-center', 'mb-5');
showResponse.appendChild(responseText);

$(document).ready(function () {
	
let required = document.querySelectorAll('input');
required.forEach(inputs => {
console.log(inputs);
inputs.setAttribute('required', true);
});

	$('#creaAddItemBtn').on('click', function () {

				let operator = $('#operator').val();
		        let brand = $('#brand').val();
		        let size = $('#size').val();
		        let model = $('#model').val();
		        let price = $('#price').val();
		        // let brand = $('input[name=""]')
		        let description = $('#description').val();
		        let description_Article = $('#description_Article').val();
		        let fileInput = document.querySelector('#inputForImg').files[0];
		     	required.forEach(inputs => {
		     		if (inputs.value) {
		     			console.log('true');
		     			responseText.innerHTML = 'successful creation';
		     		} else {
		     			console.log('false');
		     			responseText.innerHTML = 'Fields cannot be empty';
		     		}
		     	});
		        console.log(showResponse);		       

				// Crear un FormData directamente desde el formulario para asegurar que se envían
				// todos los campos con atributo name (model, brand, size, price, description_Article, operator, image)
				let formElement = document.getElementById('creaAddItemms');
				let formData = new FormData(formElement);

				$.ajax({
				url: 'includes/instruction_sales.php',
				type: 'POST',
				data: formData,
				processData: false, // No procesar los datos
                contentType: false, // No establecer el tipo de contenido
				success: function (response) {
					console.log('POST response', response);
					// Mostrar mensajes al usuario
					if (response && response.messages) {
						responseText.innerHTML = response.messages.join(' - ');
					} else {
						responseText.innerHTML = 'Respuesta desconocida del servidor.';
					}
					// Si hubo archivo subido, podemos limpiar el input o mostrar la miniatura
					if (response && response.file) {
						// limpiar input y mostrar nombre
						$('#inputForImg').val('');
						// img preview ya fue seteado por FileReader antes
					}
				},
				error: function (jqXHR, textStatus, errorThrown) {
					console.error(textStatus, errorThrown);
				}
			});
		});

let tableFindItem = $('#findItemTable tbody').first()[0];
// Reusable function to fetch and render items
function fetchMySales(seeItemValue) {
	// show spinner
	$('#salesSpinner').show();
	$.ajax({
		url: '../includes/seeMySales.php',
		method: 'POST',
		data: { seeItem: seeItemValue },
		dataType: 'json',
		success: function (response) {
			console.log('fetchMySales response', response);
			$('#salesSpinner').hide();
			// normalize response to array
			let items = [];
			if (Array.isArray(response)) items = response;
			else if (response && response.length) items = response;
			else if (response && response.mensaje) {
				tableFindItem.innerHTML = '<tr><td colspan="6">' + response.mensaje + '</td></tr>';
				return;
			}

			if (!items.length) {
				tableFindItem.innerHTML = '<tr><td colspan="6">No items found</td></tr>';
				return;
			}

			// client-side pagination
			const perPage = 10;
			let currentPage = 1;
			const totalPages = Math.ceil(items.length / perPage);

			function renderPage(page) {
				tableFindItem.innerHTML = '';
				const start = (page - 1) * perPage;
				const end = Math.min(start + perPage, items.length);
				for (let i = start; i < end; i++) {
					const it = items[i];
					let row = document.createElement('tr');
					row.innerHTML = '<td>' + it.id + '</td>' +
									'<td>' + it.model + '</td>' +
									'<td>' + it.brand + '</td>' +
									'<td>' + it.size + '</td>' +
									'<td><img src="../img/' + it.image + '" style="width:50px;height:50px"></td>' +
									'<td>' + it.price + '$</td>';
					tableFindItem.appendChild(row);
				}
			}

			function renderPagination() {
				const $p = $('#salesPagination');
				$p.empty();
				if (totalPages <= 1) return;

				// Prev
				const prevDisabled = currentPage === 1 ? 'disabled' : '';
				$p.append('<li class="page-item ' + prevDisabled + '"><a class="page-link" href="#" data-page="' + (currentPage - 1) + '">Prev</a></li>');

				for (let p = 1; p <= totalPages; p++) {
					const active = p === currentPage ? 'active' : '';
					$p.append('<li class="page-item ' + active + '"><a class="page-link" href="#" data-page="' + p + '">' + p + '</a></li>');
				}

				// Next
				const nextDisabled = currentPage === totalPages ? 'disabled' : '';
				$p.append('<li class="page-item ' + nextDisabled + '"><a class="page-link" href="#" data-page="' + (currentPage + 1) + '">Next</a></li>');

				$p.find('a.page-link').off('click').on('click', function (e) {
					e.preventDefault();
					const newPage = parseInt($(this).data('page'));
					if (!isNaN(newPage) && newPage >= 1 && newPage <= totalPages) {
						currentPage = newPage;
						renderPage(currentPage);
						renderPagination();
					}
				});
			}

			renderPage(currentPage);
			renderPagination();
		},
		error: function (jqXHR, textStatus, errorThrown) {
			$('#salesSpinner').hide();
			console.error('fetchMySales error', textStatus, errorThrown);
			tableFindItem.innerHTML = '<tr><td colspan="6">Error cargando items</td></tr>';
		}
	});
}

$('#findAnItem').on('click', function (event) {
	event.preventDefault();
	let seeItemSelect = document.getElementsByName('took');
	let seeItemB = seeItemSelect[0].value || 'all';
	fetchMySales(seeItemB);
});

let tableForEdit = $('#editItemFinder tbody').first()[0];
let selectItemEdit = document.getElementsByName('itemSelected');
	$('#findItemForEdit').on('click', function (event) {
		event.preventDefault();
		let dataItemEdit = selectItemEdit[0].value;

		fetchEditItems(dataItemEdit);
	});

// fetch items for edit view (supports 'all')
function fetchEditItems(sendEditValue) {
	$.ajax({
		url: '../includes/edititem.php',
		method: 'POST',
		data: { sendEdit: sendEditValue },
		dataType: 'json',
		success: function (response) {
			console.log('fetchEditItems', response);
			tableForEdit.innerHTML = '';
			if (!response || !response.length) {
				tableForEdit.innerHTML = '<tr><td colspan="6">No items found</td></tr>';
				return;
			}
			for (let i in response) {
				let row = document.createElement('tr');
								row.innerHTML = '<td>' + response[i].id + '</td>' +
																'<td>' + response[i].model + '</td>' +
																'<td>' + response[i].brand + '</td>' +
																'<td>' + response[i].size + '</td>' +
																'<td><img src="../img/' + response[i].image + '" style="width:50px;height:50px"></td>' +
																'<td>' + response[i].price + '$</td>' +
																'<td>' +
																	'<button class="btn btn-sm btn-primary btn-edit-article" data-id="' + response[i].id + '">Edit</button> ' +
																	'<button class="btn btn-sm btn-danger btn-delete-article" data-id="' + response[i].id + '">Delete</button>' +
																'</td>';
				tableForEdit.appendChild(row);
			}

			// attach delete handlers
			$('.btn-delete-article').off('click').on('click', function () {
				const id = $(this).data('id');
				if (!confirm('Are you sure you want to delete article #' + id + '?')) return;
				$.ajax({
					url: '../includes/deleteArticle.php',
					method: 'POST',
					data: { id: id },
					dataType: 'json',
					success: function (r) {
						if (r && r.success) {
							alert('Article deleted');
							fetchEditItems('all');
						} else {
							alert('Delete failed: ' + (r.message || 'unknown'));
						}
					},
					error: function () { alert('Delete request failed'); }
				});

				// attach edit handlers
				$('.btn-edit-article').off('click').on('click', function () {
					const id = $(this).data('id');
					// fetch article details and populate modal
					$.ajax({
						url: '../includes/seeMySales.php',
						method: 'POST',
						data: { seeItem: 'all' },
						dataType: 'json',
						success: function (data) {
							// find item
							const item = data.find(x => x.id == id);
							if (!item) { alert('Item not found'); return; }
							$('#editArticleId').val(item.id);
							$('#editModel').val(item.model);
							$('#editBrand').val(item.brand);
							$('#editSize').val(item.size);
							$('#editPrice').val(item.price);
							$('#editDescription').val(item.description);
							var editModal = new bootstrap.Modal(document.getElementById('editArticleModal'));
							editModal.show();
						},
						error: function () { alert('Failed to load item details'); }
					});
				});
			});
		},
		error: function (jqXHR, textStatus, errorThrown) {
			console.error('fetchEditItems error', textStatus, errorThrown);
			tableForEdit.innerHTML = '<tr><td colspan="6">Error cargando items</td></tr>';
		}
	});
}
});
