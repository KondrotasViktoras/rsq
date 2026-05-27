# Projektas "rsq.lt"

Šiame kataloge yra statinės svetainės "rsq.lt" failai, sukurti pagal pateiktą techninę užduotį.

## Projekto Struktūra

- `index.html`: Pagrindinis svetainės HTML failas.
- `css/style.css`: Visi svetainės stiliai.
- `js/script.js`: JavaScript kodas, atsakingas už animacijas slenkant.
- `assets/`: Katalogas, skirtas laikmenoms.
  - `icons/instagram.svg`: Instagram ikona.
  - `images/`: Šis katalogas yra skirtas svetainės nuotraukoms (`hero-photo.jpg`, `kristina-portrait.jpg`). **Pastaba:** Nuotraukos nėra pridėtos, reikia įdėti savo.
- `favicon.ico`: Svetainės ikona (reikia sukurti ir įdėti).

## Paleidimas

Norint peržiūrėti svetainę, tiesiog atidarykite `index.html` failą naršyklėje.

## Talpinimas (Deployment)

Kodas yra paruoštas talpinimui į statinių svetainių hostinimo platformas, tokias kaip Netlify, Vercel ar GitHub Pages.

### Kontaktų Forma (Netlify Forms)

Kontaktų forma `index.html` faile yra sukonfigūruota veikti su **Netlify Forms**. Norint, kad ji veiktų, tereikia:
1. Įkelti projektą į `git` repozitoriją (pvz., GitHub).
2. Prijungti repozitoriją prie Netlify ir paleisti `deploy`.
3. Netlify automatiškai aptiks `data-netlify="true"` atributą formoje ir pradės rinkti duomenis, kurie bus matomi jūsų Netlify paskyroje.

Jei naudosite kitą paslaugą, pvz., **Formspree**:
1. Sukurkite formą Formspree.
2. Pakeiskite `action` atributą `index.html` faile esančioje formoje, nurodydami savo Formspree URL, ir pridėkite `method="POST"`:
   ```html
   <form action="https://formspree.io/f/YOUR_UNIQUE_ID" method="POST" class="contact-form hidden">
   ```
3. Pašalinkite `data-netlify="true"` atributą.