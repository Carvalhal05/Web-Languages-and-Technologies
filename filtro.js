let categoriaSelect = document.querySelector("#categorias");
let precoMinInput = document.querySelector("#preco_min");
let precoMaxInput = document.querySelector("#preco_max");
let ratingMinSelect = document.querySelector("#rating_min");
let container = document.querySelector(".lista_servicos");

function Filtro() {
    let categoriaNome = categoriaSelect.value;
    let precoMin = precoMinInput.value;
    let precoMax = precoMaxInput.value;
    let ratingMin = ratingMinSelect.value;
    if (ratingMin === "") ratingMin = null;
    else ratingMin = parseInt(ratingMin);

        console.log('Enviando filtro:', {categoriaNome, precoMin, precoMax, ratingMin});


    let http = new XMLHttpRequest();
    http.open('POST', 'filtro.php');
    http.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    http.onload = function() {
        if (this.status == 200) {
            let response = JSON.parse(this.responseText);
            let out = "";
            for (item of response) {
                out += `
                    <div class="product">
                        <img src="${item.media}" alt="Imagem do serviço ${item.title}" class="service-image" />
                        <p><strong>Título:</strong> ${item.title}</p>
                        <p><strong>Descrição:</strong> ${item.description}</p>
                        <p><strong>Categoria:</strong> ${item.category_name}</p>
                        <p><strong>Freelancer:</strong> ${item.freelancer_name}</p>
                        <p><strong>Preço:</strong> ${item.price} €</p>
                        <p><strong>Entrega:</strong> ${item.delivery_time} dias</p>
                        <p><strong>Avaliação Média:</strong> ${item.avg_rating !== null ? item.avg_rating.toFixed(1) : 'Sem avaliações'}</p>
                        <form method="POST" action="administrar_carrinho.php">
                            <input type="hidden" name="action" value="adicionar">
                            <input type="hidden" name="service_id" value="${item.id}">
                            <button type="submit">Adicionar no Carrinho</button>
                        </form>
                    </div>`;
            }
            container.innerHTML = out;

        }
    }

    let data = `categoria=${encodeURIComponent(categoriaNome)}&preco_min=${encodeURIComponent(precoMin)}&preco_max=${encodeURIComponent(precoMax)}&rating_min=${ratingMin !== null ? ratingMin : ''}`;
    http.send(data);
}

categoriaSelect.addEventListener("change", Filtro);
precoMinInput.addEventListener("input", Filtro);
precoMaxInput.addEventListener("input", Filtro);
ratingMinSelect.addEventListener("change", Filtro);