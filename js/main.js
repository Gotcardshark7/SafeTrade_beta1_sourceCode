function showValue() {
	let menu = document.getElementById('select');
	let shirtWrapperSections = document.getElementById('shirtWrapperSections');
	let pantsWrapperSections = document.getElementById('pantsWrapperSections');
	let formalWrapperSections = document.getElementById('formalWrapperSections');
	let takeDiv = document.querySelector('.xY').getAttribute('data-valor');
	if (takeDiv) {

	}
	let submit = () => {
		select.submit();
	}

	if (select.value == 'zapatos') {
		show1.style.display = 'block';
		show2.style.display = 'none';
		show3.style.display = 'none';
		show4.style.display = 'none';
		hidden1.style.display = 'block';
		hidden2.style.display = 'none';
		hidden3.style.display = 'none';
		hidden4.style.display = 'none';
		shoesWrapperSections.style.display = 'block';
		shirtWrapperSections.style.display = 'none';
		pantsWrapperSections.style.display = 'none';
		formalWrapperSections.style.display = 'none';
	}

	else if (select.value == 'camisas') {
		show2.style.display = 'block';
		show1.style.display = 'none';
		show3.style.display = 'none';
		show4.style.display = 'none';
		hidden2.style.display = 'block';
		hidden1.style.display = 'none';
		hidden3.style.display = 'none';
		hidden4.style.display = 'none';
		shirtWrapperSections.style.display = 'block';
		shoesWrapperSections.style.display = 'none';
		pantsWrapperSections.style.display = 'none';
		formalWrapperSections.style.display = 'none';
	}
	else if (select.value == 'pantalones') {
		show3.style.display = 'block';
		show2.style.display = 'none';
		show1.style.display = 'none';
		show4.style.display = 'none';
		hidden3.style.display = 'block';
		hidden2.style.display = 'none';
		hidden1.style.display = 'none';
		hidden4.style.display = 'none';
		pantsWrapperSections.style.display = 'block';
		shoesWrapperSections.style.display = 'none';
		shirtWrapperSections.style.display = 'none';
		formalWrapperSections.style.display = 'none';
	}
	else if (select.value == 'franelas') {
		show4.style.display = 'block';
		show2.style.display = 'none';
		show3.style.display = 'none';
		show1.style.display = 'none';
		hidden4.style.display = 'block';
		hidden2.style.display = 'none';
		hidden3.style.display = 'none';
		hidden1.style.display = 'none';
		formalWrapperSections.style.display = 'block';
		shoesWrapperSections.style.display = 'none';
		shirtWrapperSections.style.display = 'none';
		pantsWrapperSections.style.display = 'none';
	}
}

let showShoppingCar = () => {
	let modalCss = document.querySelector('.modalCss');
	if (modalCss.style.display = 'none') {
		modalCss.style.display = 'flex';
		modalCss.style.justifyContent = 'center';
		modalCss.style.alignItems = 'center';
	}
}

let shoppingCarHidden = () => {
	let modalCss = document.querySelector('.modalCss');
	if (modalCss.style.display = 'block') {
		modalCss.style.display = 'none';
	}

}
let showChat = () => {
	let modalCssChat = document.querySelector('.modalCssChat');
	if (modalCssChat.style.display = 'none') {
		modalCssChat.style.display = 'flex';
		modalCssChat.style.justifyContent = 'center';
		modalCssChat.style.alignItems = 'center';
	}
}

let hiddenChat = () => {
	let modalCssChat = document.querySelector('.modalCssChat');
	if (modalCssChat.style.display = 'block') {
		modalCssChat.style.display = 'none';
	}
}

let showSlider = () => {
	let modalCssMenu = document.querySelector('.modalCssMenu');
	if (modalCssMenu.style.display = 'none') {
		modalCssMenu.style.display = 'block';
		modalCssMenu.style.transform = 'translateX(0px)';
		modalCssMenu.style.transition = 'transform 1s ease';
	}
}
let hiddenSlider = () => {
	let modalCssMenu = document.querySelector('.modalCssMenu');
	if (modalCssMenu.style.display = 'block') {
		modalCssMenu.style.transform = 'translateX(-1000px)';
		modalCssMenu.style.transition = 'transform 1s ease';
	}
}
// let viewArticle = () => {
// 	let articlueModal = document.querySelector('.modalArticle');
// 		if (articlueModal.style.display = 'none') {
// 			articlueModal.style.display = 'flex';
// 		}
// }

// (openArticle / closeArticle are defined later with polling support)

// Polling control for live comments
window._commentsPollers = window._commentsPollers || {};

function renderCommentsList(ancestor, comments) {
	// ancestor es el .modalArticle
	if (!ancestor) return;
	let commentsList = ancestor.querySelector('.commentsList');
	if (!commentsList) {
		// crear contenedor y reemplazar posible mensaje 'No comments yet'
		commentsList = document.createElement('div');
		commentsList.className = 'commentsList w-100';
		let target = ancestor.querySelector('.myStyleBackgroundForBoxComments');
		if (target) {
			// limpiar previo contenido
			target.innerHTML = '';
			target.appendChild(commentsList);
		}
	} else {
		commentsList.innerHTML = '';
	}

	if (!comments || comments.length === 0) {
		commentsList.innerHTML = '<div class="noComments w-100"><em>No comments yet</em></div>';
		return;
	}

	comments.forEach(function(c) {
		let div = document.createElement('div');
		div.className = 'singleComment mb-2';
		div.style.width = '100%';
		let strong = document.createElement('strong');
		strong.className = 'commentAuthor';
		strong.textContent = (c.user_name || 'Anonymous') + ':';
		let span = document.createElement('span');
		span.className = 'commentText';
		// escape text and preserve line breaks
		let text = (c.comment || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
		span.innerHTML = text.replace(/\n/g, '<br>');
		div.appendChild(strong);
		div.appendChild(document.createTextNode(' '));
		div.appendChild(span);
		commentsList.appendChild(div);
	});
}

function startCommentsPolling(productId, modalIndex) {
	// Detener si ya existe
	if (window._commentsPollers[modalIndex]) return;
	let ancestor = document.getElementById('modalArticle_' + modalIndex);
	if (!ancestor) return;
	// fetch immediately
	function fetchOnce() {
		$.ajax({
			url: 'includes/fetchComments.php',
			method: 'GET',
			data: { product_id: productId },
			dataType: 'json',
			success: function(res) {
				if (res && res.success) {
					renderCommentsList(ancestor, res.comments);
				}
			}
		});
	}
	fetchOnce();
	let id = setInterval(fetchOnce, 3000);
	window._commentsPollers[modalIndex] = id;
}

function stopCommentsPolling(modalIndex) {
	let id = window._commentsPollers[modalIndex];
	if (id) {
		clearInterval(id);
		delete window._commentsPollers[modalIndex];
	}
}

// Override openArticle/closeArticle to start/stop polling and ensure product id is available
function openArticle(index) {
	const el = document.getElementById('modalArticle_' + index);
	if (el) el.style.display = 'flex';
	// product id is stored on the textarea data-commentId
	const ta = el ? el.querySelector(`textarea[data-commentid]`) : null;
	const productId = ta ? ta.getAttribute('data-commentid') : null;
	if (productId) startCommentsPolling(productId, index);
}

function closeArticle(index) {
	const el = document.getElementById('modalArticle_' + index);
	if (el) el.style.display = 'none';
	stopCommentsPolling(index);
}

$(document).ready(function () {
	console.log('im ajaxIndex, and im working');

	// Usa un contenedor padre existente para delegar el evento
	$(document).on('click', '#sendDataShoes', function () {
		console.log('onclick is working');

		let saveDataToPhp = $('#selectShoesFromIndex').data('shoes');
		console.log('send');
		console.log(saveDataToPhp);

		$.ajax({
			url: '../includes/updateModal.php',
			data: { SelectTypeOfArticle: saveDataToPhp },
			method: 'POST',
			dataType: 'json',
			success: function (response) {
				console.log(response);
				for (let i in response) {
					console.log(response[i]);
				}
			},
			error: function (jqXHR, textStatus, errorThrown) {
				console.error(textStatus, errorThrown);
			}
		});
	});
});
let ajaxMessage = (commentary, idCommentary, tempId) => {
	if (commentary && idCommentary) {console.log ('the data its here ' + commentary + " " + idCommentary );}
		$.ajax({
			url: '../includes/sendMessage.php',
			data: { commentary: commentary, id: idCommentary },
			method: 'POST',
			dataType: 'json',
			success: function (response) {
				console.log('sendMessage response', response);
				// Si la respuesta indica éxito, considerar como enviado (usar comment devuelto si existe, sino usar el texto enviado)
				if (response && response.success) {
					let c = response.comment || { comment: commentary, product_id: idCommentary, user_name: 'You' };
					let author = c.user_name || 'Anonymous';
					let text = c.comment || commentary || '';
					let productId = c.product_id || idCommentary;

					// Intentar encontrar el elemento provisional por tempId y actualizarlo
					let provisional = null;
					if (tempId) {
						provisional = document.querySelector(`.singleComment[data-temp-id='${tempId}']`);
					}

					if (provisional) {
						// actualizar provisional: quitar clase pending, setear datos reales
						provisional.removeAttribute('data-temp-id');
						provisional.classList.remove('pending');
						provisional.classList.add('confirmed');
						let strong = provisional.querySelector('.commentAuthor');
						if (strong) strong.textContent = author + ':';
						let span = provisional.querySelector('.commentText');
						if (span) span.innerHTML = (text.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/\n/g, '<br>'));
							// reemplazar el elemento indicador por uno nuevo con el check
							let indicator = provisional.querySelector('.pendingIndicator');
							if (indicator) {
								let check = document.createElement('small');
								check.className = 'ms-2 sentIndicator';
								check.textContent = '✓';
								// inicialmente invisible para animar
								check.style.opacity = '0';
								check.style.transform = 'scale(0.9)';
								indicator.parentNode.replaceChild(check, indicator);
								// animación
								setTimeout(function() { check.style.transition = 'opacity 200ms ease, transform 200ms ease'; check.style.opacity = '1'; check.style.transform = 'scale(1)'; }, 10);
							} else {
								// fallback: si no existe el indicador, crear uno y eliminar cualquier texto 'sending...'
								// eliminar nodos de texto residuales
								for (let node of Array.from(provisional.childNodes)) {
									if (node.nodeType === Node.TEXT_NODE && node.textContent && node.textContent.match(/sending\.\.\./i)) {
										node.textContent = node.textContent.replace(/sending\.\.\./ig, '');
									}
								}
								let check2 = document.createElement('small');
								check2.className = 'ms-2 sentIndicator';
								check2.textContent = '✓';
								provisional.appendChild(check2);
								setTimeout(function() { check2.style.transition = 'opacity 200ms ease, transform 200ms ease'; check2.style.opacity = '1'; check2.style.transform = 'scale(1)'; }, 10);
							}
					} else {
						// fallback: insertar como antes si no existe provisional
						let modalContainer = document.querySelector(`div.modalArticle[data-comments] textarea[data-commentid='${productId}']`);
						let commentsList = null;
						if (modalContainer) {
							let ancestor = modalContainer.closest('.modalArticle');
							if (ancestor) {
								commentsList = ancestor.querySelector('.commentsList');
							}
						}
						if (!commentsList) {
							let ta = document.querySelector(`textarea[data-commentid='${productId}']`);
							if (ta) {
								let anc = ta.closest('.modalArticle');
								if (anc) commentsList = anc.querySelector('.commentsList');
							}
						}
						if (commentsList) {
							let div = document.createElement('div');
							div.className = 'singleComment mb-2 confirmed';
							div.style.width = '100%';
							let strong = document.createElement('strong');
							strong.className = 'commentAuthor';
							strong.textContent = author + ':';
							let span = document.createElement('span');
							span.className = 'commentText';
							span.innerHTML = (text.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/\n/g, '<br>'));
							div.appendChild(strong);
							div.appendChild(document.createTextNode(' '));
							div.appendChild(span);
							commentsList.insertBefore(div, commentsList.firstChild);
						}
					}

					// Limpiar textarea usada
					let ta2 = document.querySelector(`textarea[data-commentid='${productId}']`);
					if (ta2) ta2.value = '';
				} else {
					// respuesta sin success: marcar provisional como fallo si existe
					if (tempId) {
						let provisional = document.querySelector(`.singleComment[data-temp-id='${tempId}']`);
						if (provisional) {
							provisional.classList.remove('pending');
							provisional.classList.add('failed');
							let indicator = provisional.querySelector('.pendingIndicator');
							if (indicator) {
								indicator.classList.remove('pendingIndicator');
								indicator.classList.add('failedIndicator');
								indicator.textContent = '✗';
							}
						}
					}
				}
			},
			error: function (jqXHR, textStatus, errorThrown) {
				console.error(textStatus, errorThrown);
				if (tempId) {
					let provisional = document.querySelector(`.singleComment[data-temp-id='${tempId}']`);
					if (provisional) {
						provisional.classList.remove('pending');
						provisional.classList.add('failed');
					}
				}
			}
		});
	}
let sendAllMessage = (commentId) => {
	// Selecciona el textarea por su data-commentId
	let textarea = document.querySelector(`textarea[data-commentid='${commentId}']`);
	// comprobar si el usuario está logueado según el modal
	let modal = textarea ? textarea.closest('.modalArticle') : document.getElementById('modalArticle_' + commentId);
	if (modal) {
		let logged = modal.getAttribute('data-logged');
		if (logged === '0' || logged === null) {
			// Abrir modal inline de login y recordar el modal objetivo
			window._inlineLoginTargetModal = modal;
			document.getElementById('inlineLoginError').style.display = 'none';
			document.getElementById('inlineEmail').value = '';
			document.getElementById('inlinePassword').value = '';
			document.getElementById('inlineLoginModal').style.display = 'flex';
			return;
		}
	}
	if (textarea) {
		let comentario = textarea.value;
		// Puedes acceder también al atributo si es necesario
	let commentIdAttr = textarea.getAttribute('data-commentid');
		console.log('Comentario:', comentario);
		console.log('ID del comentario:', commentIdAttr);
			// Si no hay texto, no enviar
			if (!comentario || comentario.trim() === '') return;

			// Crear ID provisional
			let tempId = 't_' + Date.now() + '_' + Math.floor(Math.random() * 1000);

			// Insertar comentario provisional en el DOM inmediatamente (optimistic UI)
			let anc = textarea.closest('.modalArticle');
			let commentsList = anc ? anc.querySelector('.commentsList') : null;
			// Si no existe, crear contenedor dentro de .myStyleBackgroundForBoxComments
			if (!commentsList && anc) {
				let target = anc.querySelector('.myStyleBackgroundForBoxComments');
				if (target) {
					target.innerHTML = '';
					let d = document.createElement('div');
					d.className = 'commentsList w-100';
					target.appendChild(d);
					commentsList = d;
				}
			}
			if (commentsList) {
				let div = document.createElement('div');
				div.className = 'singleComment mb-2 pending';
				div.setAttribute('data-temp-id', tempId);
				div.style.width = '100%';
				let strong = document.createElement('strong');
				strong.className = 'commentAuthor';
				strong.textContent = 'You:';
				let span = document.createElement('span');
				span.className = 'commentText';
				// escape user text
				let safeText = comentario.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
				span.innerHTML = safeText.replace(/\n/g, '<br>');
				// small indicator
				let indicator = document.createElement('small');
				indicator.className = 'ms-2 text-muted pendingIndicator';
				indicator.textContent = 'sending...';
				div.appendChild(strong);
				div.appendChild(document.createTextNode(' '));
				div.appendChild(span);
				div.appendChild(indicator);
				commentsList.insertBefore(div, commentsList.firstChild);
			}

			// Llamar al AJAX pasando el tempId para reconciliar
			ajaxMessage(comentario, commentIdAttr, tempId);
		// Aquí puedes agregar el código para enviar el comentario
	} else {
		console.error('Textarea no encontrada para ID:', commentId);
	}
    
};

// end of file

// Delegated handler: retry sending failed comments
document.addEventListener('click', function(e) {
	let el = e.target;
	if (el && el.classList && el.classList.contains('retryComment')) {
		let parent = el.closest('.singleComment');
		if (!parent) return;
		let original = parent.getAttribute('data-original-text');
		let productId = parent.getAttribute('data-product-id');
		if (!original || !productId) return;
		// remove retry button
		el.remove();
		// mark as pending again
		parent.classList.remove('failed');
		parent.classList.add('pending');
		// recreate indicator on retry
		let pending = document.createElement('small');
		pending.className = 'ms-2 text-muted pendingIndicator';
		pending.textContent = 'sending...';
		parent.appendChild(pending);
		// send again with new tempId
		let newTemp = 't_' + Date.now() + '_' + Math.floor(Math.random() * 1000);
		parent.setAttribute('data-temp-id', newTemp);
		ajaxMessage(original, productId, newTemp);
	}
});

// Inline login handlers
document.getElementById('inlineLoginCancel').addEventListener('click', function() {
	document.getElementById('inlineLoginModal').style.display = 'none';
	window._inlineLoginTargetModal = null;
});

document.getElementById('inlineLoginSubmit').addEventListener('click', function() {
	let email = document.getElementById('inlineEmail').value;
	let password = document.getElementById('inlinePassword').value;
	let err = document.getElementById('inlineLoginError');
	err.style.display = 'none';
	if (!email || !password) {
		err.textContent = 'Fill email and password'; err.style.display = 'block'; return;
	}
	// AJAX POST
	$.ajax({
		url: 'includes/ajaxLogin.php',
		method: 'POST',
		data: { email: email, password: password },
		dataType: 'json',
		success: function(res) {
			if (res && res.success) {
				// close modal
				document.getElementById('inlineLoginModal').style.display = 'none';
				// inject textarea and send button into the target modal so user can resend without reload
				let target = window._inlineLoginTargetModal;
				if (target) {
					target.setAttribute('data-logged', '1');
					let productId = target.getAttribute('data-productid');
					// find the container where textarea was originally
					let container = target.querySelector('.containerChat');
					if (container) {
						// remove not-logged message if present
						let notLogged = container.querySelector('.not-logged-message');
						if (notLogged) notLogged.remove();
						// insert textarea
						let left = container.querySelector('.aticlesComents');
						if (left) {
							left.innerHTML = `<textarea class='comentary commentBox' data-commentid='${productId}'></textarea>`;
						}
						// insert send button
						let sendDiv = container.querySelector('.containerSendMessage');
						if (sendDiv) {
							sendDiv.innerHTML = `<button class='sendMessageArticle forAllButtons' onclick='sendAllMessage(${productId})'>Send</button>`;
						}
					}
				}
				window._inlineLoginTargetModal = null;
				return;
			} else {
				err.textContent = (res && res.message) ? res.message : 'Login failed'; err.style.display = 'block';
			}
		},
		error: function() {
			err.textContent = 'Server error'; err.style.display = 'block';
		}
	});
});


