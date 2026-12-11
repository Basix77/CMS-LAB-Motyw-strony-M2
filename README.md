# Propeller IT – motyw blokowy (MP2)

Motyw blokowy (block theme) WordPressa dla strony firmy **Propeller IT** z MP1 (studio automatyzacji i AI dla małych firm, hasło „Rozpędzamy Twój biznes.”).

- **Motyw bazowy:** Twenty Twenty-Five (TT5). Wygląd strony z MP1 został przeniesiony z edytora witryny (baza danych) do plików motywu.
- **Środowisko:** WordPress Playground (WordPress 7.2) + to repozytorium GitHub.
- **Wersja:** 1.0.0 (historia wersji: zakładka Releases / tagi).
- **Licencja:** GNU GPL v2 lub nowsza.

## 1. Dlaczego motyw blokowy (a nie potomny)

Strona z MP1 działała na Twenty Twenty-Five, czyli na motywie blokowym. Cały wygląd (kolory, nagłówek, stopka, szablony) był ustawiony w edytorze witryny i zapisany w bazie danych. Motyw blokowy pozwala przenieść te ustawienia 1:1 do plików (`theme.json`, `templates/`, `parts/`) i dalej edytować je w edytorze witryny. Motyw potomny ma sens przy motywie klasycznym (PHP) albo gdy chcemy nadpisać tylko kilka plików rodzica. Tutaj musielibyśmy i tak nadpisać prawie wszystko, a aktualizacja TT5 mogłaby zmienić wygląd. Własny motyw blokowy nie zależy od rodzica.

## 2. Struktura plików (co robi każdy plik)

| Plik | Co robi |
|---|---|
| `style.css` | Nagłówek motywu (nazwa, autor, wersja, licencja, text domain). Dzięki niemu WordPress rozpoznaje motyw. Style wizualne są w `theme.json`. |
| `theme.json` | Ustawienia i style: paleta kolorów, czcionki, rozmiary, odstępy, szerokość treści, style elementów i bloków, CSS dostępności (`styles.css`), lista części szablonu. Presety tworzą zmienne CSS `--wp--preset--*`. |
| `functions.php` | Hooki PHP: tłumaczenia motywu, 2 style bloków, dopisek pod wpisem, krótsze zajawki. |
| `templates/index.html` | Szablon awaryjny (ostatni w hierarchii): lista wpisów „Aktualności” z zajawkami po 25 słów. |
| `templates/front-page.html` | Strona główna złożona z 4 wzorców motywu (hero, usługi, zalety, opinie). |
| `templates/page.html` | Zwykła strona: obrazek wyróżniający, tytuł H1, treść strony. |
| `templates/page-o-nas.html` | Szablon tylko dla strony o slugu `o-nas`: tytuł, treść i wzorzec CTA. |
| `templates/single.html` | Pojedynczy wpis: tytuł, data, kategoria, treść, nawigacja poprzedni/następny. |
| `templates/archive.html` | Archiwa (kategorie, tagi, daty): tytuł archiwum i lista wpisów. |
| `templates/search.html` | Wyniki wyszukiwania z polem wyszukiwarki. |
| `templates/404.html` | Błąd 404: komunikat, wyszukiwarka, przycisk na stronę główną (wzorzec `strona-404`). |
| `parts/header.html` | Nagłówek: logo witryny i nawigacja. |
| `parts/footer.html` | Stopka: nazwa i hasło firmy, kontakt, wzorzec dolnego paska. |
| `patterns/hero-cta.php` | Hero: H1 z hasłem firmy, opis, 2 przyciski (Kontakt, Oferta). |
| `patterns/uslugi.php` | 3 usługi w kolumnach. |
| `patterns/zalety.php` | Lista korzyści „Dlaczego warto wybrać Propeller IT?”. |
| `patterns/opinie.php` | Cytat z opinią klienta (oznaczona jako przykładowa). |
| `patterns/cta-konsultacja.php` | Sekcja zachęty do kontaktu (używana na „O nas” i „Oferta”). |
| `patterns/stopka-dolna.php` | Dolny pasek stopki: ©, polityka prywatności, oznaczenie treści z AI (ukryty we Wstawiaczu). |
| `patterns/strona-404.php` | Treść strony 404 (ukryta we Wstawiaczu). |
| `styles/sections/section-1.json` | Styl sekcji „Style 1” z TT5 (beżowe tło `accent-5`), używany w stopce i CTA. |
| `assets/fonts/` | Czcionki Manrope i Fira Code hostowane lokalnie (z TT5). |
| `zrzuty/` | Zrzuty ekranu do dokumentacji (pkt 12). |
| `motyw-potomny-l05/propeller-it-child/` | Osobny motyw potomny Twenty Twenty-One: ćwiczenie L05 G1 i G2 (pkt 11). Nie jest częścią motywu blokowego. |

## 3. Hierarchia szablonów (widok → szablon → dlaczego)

Sprawdzone na żywej stronie: „Edytuj witrynę” na danym widoku pokazuje nazwę użytego szablonu.

| Widok | Szablon | Dlaczego |
|---|---|---|
| Strona główna (statyczna strona „PropellerIT”) | `front-page.html` | `front-page` ma pierwszeństwo przed `home` i `page` dla strony głównej. |
| O nas (`/o-nas/`) | `page-o-nas.html` | `page-{slug}` jest bardziej szczegółowy niż `page`. |
| Oferta, Kontakt, Jak działamy?, Polityka prywatności | `page.html` | Brak `page-{slug}` dla tych stron, więc `page`. |
| Pojedynczy wpis | `single.html` | Brak `single-post`, więc `single`. |
| Aktualności (strona wpisów) | `index.html` | Brak `home.html`, więc ostatni w hierarchii `index`. |
| Kategoria, np. „Automatyzacja” | `archive.html` | Brak `category.html`, więc `archive`. |
| Wyniki wyszukiwania | `search.html` | Szablon `search`. |
| Nieistniejący adres | `404.html` | Szablon `404`. |

Przykład z obrony: strona „Kontakt” przy `page.html` i `index.html` używa `page.html`. Po dodaniu `page-kontakt.html` WordPress weźmie `page-kontakt.html`, bo jest bardziej szczegółowy.

## 4. Hooki (functions.php)

Wszystkie funkcje mają prefiks `propeller_it_`, który chroni przed konfliktem nazw z WordPressem i wtyczkami. Teksty są owinięte w funkcje tłumaczeń z domeną `propeller-it`.

| Hook | Typ | Funkcja | Co robi |
|---|---|---|---|
| `after_setup_theme` | akcja | `propeller_it_setup` | Ładuje tłumaczenia motywu (`load_theme_textdomain`). |
| `init` | akcja | `propeller_it_register_block_styles` | Rejestruje 2 style bloków: „Z cieniem” (Przycisk) i „Karta” (Grupa). |
| `the_content` | filtr | `propeller_it_dopisek_pod_wpisem` | Pod treścią pojedynczego wpisu dopisuje „Masz pytania o automatyzację? Napisz do nas.” z linkiem do Kontaktu. Zawsze zwraca `$content`. |
| `excerpt_length` | filtr | `propeller_it_dlugosc_zajawki` | Skraca automatyczne zajawki do 25 słów tam, gdzie WordPress tworzy je sam (np. kanał RSS `/feed/`, motywy klasyczne). |

Uwaga (sprawdzone na stronie): blok Zajawka w szablonach motywu blokowego na czas renderowania nadpisuje filtr `excerpt_length` (z priorytetem `PHP_INT_MAX`) i używa własnego atrybutu `excerptLength`. Dlatego na liście Aktualności, w archiwach i w wyszukiwarce długość 25 słów ustawiam w szablonach (`"excerptLength":25`). Filtr zostaje dla miejsc poza blokiem.

Akcja wykonuje kod w danym momencie i nic nie zwraca. Filtr dostaje wartość, zmienia ją i musi ją zwrócić: filtr `the_content` bez `return` dałby pustą treść wpisu.

## 5. Style bloków i wzorce

- **Style bloków** (`register_block_style`): zmieniają wygląd istniejącego bloku, dodając klasę `is-style-…`. „Z cieniem” to miękki szary cień przycisku, „Karta” to grupa z białym tłem, obramowaniem, zaokrągleniem 28 px i cieniem. Kolory pochodzą z tokenów palety.
- **Wzorce** (`patterns/*.php`): gotowe zestawy bloków. WordPress rejestruje je automatycznie z nagłówka (Title, Slug, Categories). Teksty idą przez `esc_html_e()`, a linki przez `esc_url( home_url() )`, więc działają także pod innym adresem witryny.
- **Kiedy co:** styl bloku służy do innego wyglądu jednego bloku, wzorzec do gotowego układu wielu bloków, a blok dynamiczny (`render.php`) do treści liczonej na serwerze przy każdym wyświetleniu. Bloku dynamicznego nie robiłam (zadanie rozszerzone L05 B1-B3).

## 6. Decyzje projektowe i zmiany względem Twenty Twenty-Five

- **Slugi kolorów i rozmiarów jak w TT5** (`base`, `contrast`, `accent-1…6`, `small…xx-large`), bo treść stron z MP1 odwołuje się do nich. Inne slugi spowodowałyby zniknięcie kolorów w treści.
- **Kolory marki zmienione przez Create Block Theme:** `accent-1` `#FFEE58` → `#d9cdb4`, `accent-2` `#F6CFF4` → `#94744d`, `accent-3` `#503AA8` → `#6b4f2e` (brąz pasujący do logo). Linki i fokus używają `accent-3`.
- **Styl z MP1 przeniesiony do `theme.json`:** nagłówki o wadze 600 na gradiencie z zaokrągleniem 28 px, szerokość treści 1200/1440 px, zaokrąglone grupy i tytuły. Gradient liczy się z tokenu `accent-3` (`color-mix`), więc zmienia się razem z kolorem marki.
- **Dodatkowy CSS z MP1 przeniesiony z bazy do `theme.json` → `styles.css`:** widoczny fokus, `scroll-padding`, cele 24 px, `clamp` dla H1, mobile.
- Nazwa witryny w stopce ma odstęp z boków i wysokość linii 1,35, żeby mieściła się w owalu również na telefonie.
- **Jeden H1 na widok:** `front-page.html` nie ma tytułu strony, bo H1 jest w hero. Ze strony Oferta usunięty został hero z MP1, czyli drugi H1.
- **Nagłówek bez nazwy witryny:** logo zawiera już nazwę firmy, więc nie powtarzamy jej obok.
- **Linki przez `home_url()`:** Playground działa pod adresem `/scope:…/`, więc linki „/kontakt/” wpisane na sztywno by nie działały.
- **Nowe względem TT5:** `front-page.html`, `page-o-nas.html`, `functions.php`, 7 własnych wzorców, 2 style bloków, własna stopka i nagłówek. Szablonów TT5, których nie potrzebujemy (np. `home.html`, warianty `page-no-title`), nie ma.

## 7. Dostępność (WCAG 2.2)

| Tekst | Tło | Kontrast | Wynik |
|---|---|---|---|
| Tekst `contrast` #111111 | `base` #FFFFFF | 18,88:1 | OK |
| Tekst `contrast` #111111 | `accent-5` #FBFAF3 (stopka, CTA) | 18,05:1 | OK |
| Linki `accent-3` #6b4f2e | `base` #FFFFFF | 7,55:1 | OK |
| Linki `accent-3` #6b4f2e | `accent-5` #FBFAF3 | 7,21:1 | OK |
| Przycisk: `base` #FFFFFF | `contrast` #111111 | 18,88:1 | OK |
| Nagłówek #111111 | jasny koniec gradientu (≈ #D9D1C9) | 12,51:1 | OK |
| Nagłówek #111111 | ciemny koniec gradientu (≈ #97846D) | 5,25:1 | OK |
| Data wpisu `accent-4` #686868 | `base` #FFFFFF | 5,57:1 | OK |
| Tekst w stylu „Karta” #111111 | `base` #FFFFFF | 18,88:1 | OK |

`accent-1` i `accent-2` służą tylko do dekoracji i nie są używane jako kolor tekstu (`accent-2` na białym = 4,32:1, za mało dla tekstu). Wcześniejszy fiolet linków tytułów wpisów na gradiencie miał 1,94:1, dlatego tytuły wpisów mają kolor `contrast`.

Inne: widoczny fokus (3 px, `accent-3`), `scroll-padding-top` (fokus niezasłonięty, 2.4.11), cele dotykowe min. 24×24 px (2.5.8), jeden H1 na widok, etykieta pola wyszukiwarki na stronie 404.

## 8. Licencje czcionek i grafik

| Materiał | Źródło | Licencja |
|---|---|---|
| Manrope | z motywu Twenty Twenty-Five | SIL Open Font License 1.1 |
| Fira Code | z motywu Twenty Twenty-Five | SIL Open Font License 1.1 |
| Kod bazowy (theme.json, section-1.json) | Twenty Twenty-Five (WordPress.org) | GPL v2 lub nowsza |
| Logo Propeller IT | wygenerowane w ChatGPT (MP1), plik w bibliotece mediów, nie w motywie | oznaczone na stronie jako grafika z AI |

Czcionki są hostowane lokalnie (`assets/fonts/`), bez Google Fonts. To ważne dla RODO, bo nie wysyłamy adresu IP odwiedzającego do Google.

## 9. Instalacja

1. Pobierz ZIP motywu (Releases albo ZIP z Create Block Theme). W środku musi być folder `propeller-it/` ze `style.css`.
2. Kokpit → Wygląd → Motywy → Dodaj motyw → Wyślij motyw na serwer → wybierz ZIP → Zainstaluj → Włącz.
3. Logo (Wygląd → Edytor → Tożsamość) i menu nawigacji są ustawieniami witryny w bazie, a nie częścią motywu. Na nowej stronie trzeba je ustawić.
4. Strona główna: Ustawienia → Czytanie → „Statyczna strona”. Wtedy działa `front-page.html`.

## 10. Wersjonowanie i Create Block Theme

- Repozytorium ma historię commitów z opisami po polsku (każdy krok osobno). Pliki wgrywałam przez „Add file → Upload files” na github.com.
- Tagi wersji przez Releases (np. `v0.4.0`). Przed tagiem podnoszę `Version` w `style.css`.
- **Create Block Theme:** w edytorze witryny zmieniłam kolory marki i szerokość logo (160 → 180 px). Przed zapisem zmiany były tylko w bazie danych. Po „Save Changes to Theme” trafiły do plików `theme.json` i `parts/header.html` (commit „Create Block Theme: kolory marki i większe logo…”). Opcje: bez „Save Fonts” (czcionki już są w motywie), bez „Save Patterns” (wzorzec Hero z MP1 zostaje w bazie), z „Remove Navigation Refs” (bez numeru menu z mojej bazy).
- `.gitignore` pomija `*.zip`, `node_modules/` i `.DS_Store`.
- ZIP z Create Block Theme (Export Zip, wersja 1.0.0) zainstalowałam testowo w czystym Playground. Motyw działa, a zrzut stylu „Karta” w pkt 12 pochodzi właśnie z tej instalacji.

## 11. Zadania z L05 (motyw potomny) w wersji blokowej

Karta L05 jest pisana pod motyw potomny. Odpowiedniki w moim motywie:

| L05 | U mnie |
|---|---|
| `style.css` z `Template:` | Nie dotyczy: motyw blokowy nie ma rodzica, więc nie ma pola `Template:`. |
| `wp_enqueue_style` arkusza potomka | Nie dotyczy: style są w `theme.json`, WordPress generuje CSS sam. |
| `page-o-nas.php` | `templates/page-o-nas.html` (ta sama hierarchia `page-{slug}`). |
| Filtry `excerpt_length`, `the_content` i akcja z tłumaczeniami | Są w `functions.php` (pkt 4). |
| `register_block_style` „Z cieniem” i „Karta” | Są w `functions.php` (pkt 5). |

### Ćwiczenie L05 G1–G2: motyw potomny Twenty Twenty-One

Żeby zrobić też obowiązkowe zadania L05 G1 i G2 dosłownie, w folderze `motyw-potomny-l05/propeller-it-child/` jest mały motyw potomny klasycznego motywu Twenty Twenty-One. Przetestowałam go w czystym WordPress Playground (zrzut `zrzuty/motyw-potomny-o-nas.png`).

| Plik | Co robi |
|---|---|
| `style.css` | Nagłówek z `Template: twentytwentyone` (nazwa **folderu** rodzica; błędna nazwa = motyw uszkodzony). Nadpisuje kolor linków (`#6b4f2e`, brąz marki) i krój nagłówków (Manrope, plik w `assets/fonts/`). Pasek po lewej przy tytule pokazuje się tylko na stronie „O nas”. |
| `functions.php` | Akcja `wp_enqueue_scripts` → `propeller_it_child_enqueue_styles()` ładuje arkusz potomka z zależnością od `twenty-twenty-one-style`, czyli po arkuszu rodzica. |
| `page-o-nas.php` | Szablon tylko dla strony o slugu `o-nas` (hierarchia: `page-o-nas.php` potomka → `page.php` rodzica → `index.php`). Rodzic otwiera `<main>` w `header.php`, więc szablon wypisuje tylko `<article>` z klasą `pit-o-nas`. |

Co widać na zrzucie: brązowy pasek przy tytule (działa `page-o-nas.php`), brązowy link, krój Manrope. Tło zostało zielone, bo motyw potomny dziedziczy wszystko po rodzicu i nadpisuje tylko to, co sam zdefiniuje. Karta wymaga zmiany co najmniej linków i kroju nagłówków. Tytuł ma cienką wagę rodzica, bo selektor rodzica `h1.entry-title` jest bardziej szczegółowy niż mój `.entry-title`. Plików rodzica nie zmieniałam.

## 12. Zrzuty ekranu

5 zrzutów zgodnie z listą oddania L05: strona główna, „O nas”, styl bloku w edytorze, widok mobilny oraz motyw potomny z ćwiczenia L05.

**Strona główna**

![Strona główna](zrzuty/strona-glowna.png)

**„O nas” (szablon `page-o-nas.html`)**

![O nas](zrzuty/o-nas.png)

**Style bloków w edytorze: „Karta” (zaznaczona grupa, styl widoczny w panelu Styles) i „Z cieniem” (przycisk pod nią).** Ten zrzut pochodzi z czystego Playground po instalacji ZIP-a z Create Block Theme, dlatego interfejs jest po angielsku.

![Style bloków Karta i Z cieniem w edytorze](zrzuty/styl-bloku-karta-edytor.png)

**Widok mobilny strony głównej**

![Widok mobilny](zrzuty/widok-mobilny-strona-glowna.png)

**Motyw potomny Twenty Twenty-One: strona „O nas” (ćwiczenie L05)**

![Motyw potomny O nas](zrzuty/motyw-potomny-o-nas.png)

## 13. Znane ograniczenia

- Teksty w szablonach `.html` (np. „Aktualności”, „Kategoria:”) nie są tłumaczalne, bo w plikach HTML nie ma PHP. Dlatego teksty sekcji są we wzorcach PHP.
- Wzorzec wstawiony w treść strony zapisuje w bazie pełny adres linku z chwili wstawienia (w Playground z `/scope:…/`).

## 14. Użycie AI

| Narzędzie | Do czego | Co zrobiłam i sprawdziłam sama |
|---|---|---|
| Claude (Anthropic) | Napisał pliki motywu (`theme.json`, szablony, części, wzorce, `functions.php`) i to README, wyjaśniał każdy plik, liczył kontrast, sprawdzał repozytorium po commitach. | Wybrałam ścieżkę (motyw blokowy) i kolory marki, zdecydowałam o wyglądzie (np. szary cień zamiast fioletowego, „Nasze usługi” i jeden przycisk CTA na Oferta). Każdą wersję testowałam w Playground i zgłaszałam błędy (podwójna nazwa w nagłówku, rozjechana stopka, brak stylu we wzorcu). Zrobiłam zmiany w edytorze i zapis przez Create Block Theme, commity, tagi i zrzuty. |
| ChatGPT (OpenAI) | W MP1: koncepcja firmy, persony, teksty na stronie, logo. Te teksty są użyte we wzorcach. | Teksty wybrałam i poprawiłam w MP1. Treści i logo z AI są oznaczone w stopce strony. |

Umiem wyjaśnić i zmienić każdy plik tego motywu (patrz tabela w pkt 2).
