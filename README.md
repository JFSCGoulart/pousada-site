# Pousada Safira — versão estática

Esta pasta contém uma versão independente do site em HTML, CSS e JavaScript. Ela não usa Laravel, PHP, Composer ou banco de dados. Abra `index.html` no navegador ou publique os arquivos em qualquer hospedagem de site estático.

## Páginas

- `index.html` — página inicial
- `quartos.html` e `quarto.html?slug=...` — lista e detalhes das acomodações
- `galeria.html` — fotos com filtros e visualização ampliada
- `sobre.html` — apresentação da pousada
- `contato.html` — telefone, e-mail, endereço e mapa

## Ajustes

Edite o objeto `site` no início de `assets/js/site.js` para alterar WhatsApp, telefone, e-mail, endereço e redes sociais. Os textos, preços, comodidades e fotos dos quartos também ficam nesse arquivo.

As imagens copiadas do projeto original estão em `assets/images`. Algumas fontes, fotos de capa e o mapa são carregados de serviços externos e precisam de conexão com a internet.
