# Finimpresa – report staging del 19/11/2026

Sito: https://finimpresa.propagandaadv.com/ (verificato con `wp_get_site_info`: è lo staging, non finimpresa.it).

## 0. Cose da sapere subito
- **Backup non possibile con gli strumenti disponibili**: SiteVault non è attivo e non c'è UpdraftPlus. Ho creato bozze di sicurezza (Contatti ID 233, Privacy ID 235, Footer ID 237) e ogni modifica ha un token di annullamento valido 72 ore. Consiglio uno snapshot dal pannello hosting prima di andare avanti.
- **Yoast non è installato**: titoli/meta description SEO e profili social di Yoast non sono impostabili. Servono un plugin SEO e la tua decisione.
- Nessuno strumento per creare **utenti/ruoli** né per **eliminare widget Elementor**: vedi sezioni 4 e 1.
- Cookie banner/Complianz non presenti: la mappa Google incorporata carica contenuti di Google senza consenso.

## 1. Sedi
- Contatti: dati corretti (sede operativa Via Fernando Malavolti 31/A, 41122 Modena (MO); sede legale Via Fernando Malavolti 27, 41122 Modena (MO)). Mappa Google incorporata della sede 31/A (iframe, senza chiavi API). Nuova sezione «Le nostre sedi» con tre gruppi: Sedi operative (Modena 31/A, Bologna), Sedi territoriali presso CNA (Carpi, Mirandola, Vignola, Sassuolo, Pavullo nel Frignano – attiva dal 02/11/2026), «Consulenza presso CNA Imola» (card tratteggiata, badge «Presenza di consulenza», nota «A Imola non abbiamo una sede»). Ogni card ha il link «Indicazioni» (Google Maps).
- Footer: sede legale già corretta nella sostanza; ho aggiunto «Fernando» e «(MO)».
- «Paullo»: nel sito live non c'era; compariva solo nel backup (bozza ID 188). Ovunque ora «Pavullo nel Frignano».
- Mappa con tutti i punti: **non fatta**. Serve una Google My Maps creata dal cliente o una chiave API; la mappa singola resta.
- Rimane in Contatti la vecchia griglia a 5 card, **nascosta via CSS** (non si possono eliminare widget con gli strumenti disponibili). Va cancellata dall'editor Elementor (ID 16c2936). Le vecchie icone social di Contatti (ID a828060c) sono nascoste allo stesso modo.
- Etichetta del bottone sotto la foto: «Indicazioni per la sede legale su Google Maps» (il link punta a Via Malavolti 27, non modificabile da qui).
- Frase «Al fianco di CNA Modena e CNA Imola…» (Home, Chi siamo, Metodo, Per chi lavoriamo, Contatti, footer): lasciata invariata. **Da validare**: con le nuove sedi CNA potrebbe diventare «CNA Modena e Imola e le sedi territoriali».

## 2. Social
- Footer (nuova riga «Seguici sui social» sotto la riga del copyright) e Contatti (sezione sedi): Facebook (senza `?locale=it_IT`), Instagram, LinkedIn. `target="_blank"`, `rel="noopener"`, `aria-label` («Finimpresa su LinkedIn», ecc.). Verificati su 10 pagine, desktop e mobile.
- Nel footer le icone sono in un contenitore sotto il footer principale (non nella colonna del brand): per spostarle basta trascinarle nell'editor.
- Yoast: non installato, URL non inseriti nei dati strutturati.

## 3. Bandi (pubblicati)
| Bando | URL | Stato | Scadenza campo | Note |
|---|---|---|---|---|
| Fondo Energia 2026 | /bandi/fondo-energia-2026/ | In corso | 30/11/2026 | domande dal 12/10/2026 ore 11:00 al 30/11/2026 ore 16:00, salvo esaurimento fondi |
| Brevetti+ 2026 | /bandi/brevetti-2026/ | Di prossima uscita | 25/11/2026 | sportello 25/11/2026 ore 12:00–18:00, poi giorni lavorativi successivi dalle 10:00 |
| Marchi+ 2026 | /bandi/marchi-2026/ | Di prossima uscita | 03/12/2026 | **La scheda indica la data**: 3 dicembre 2026 ore 12:00–18:00 (nella tua tabella risultava mancante) |
| Iperammortamento – Nuovo Piano Transizione 5.0 | /bandi/iperammortamento-nuovo-piano-transizione-5-0/ | In corso | 15/11/2028 | termine ultimo per la comunicazione di completamento; nessuna scadenza di apertura (preventiva dal 12/06/2026, conferma dal 21/07/2026, completamento dal 15/10/2026) |

**Inferenze da confermare con il cliente:** stati e scadenze della tabella; «Ambito: Nazionale» per Brevetti+, Marchi+, Iperammortamento (ministeriali); stato «Di prossima uscita» per Marchi+; scadenza 2028 per l'Iperammortamento.

Dove sta il testo: il template Singolo Bando mostra **solo i campi ACF**, non l'editor. Il testo completo è nel campo «Sintesi del bando»; nell'editor c'è solo una riga di descrizione. Il CTA finale («Parla con un consulente» → Contatti) è già nel template.

Ritocchi alla forma (nessuna cifra o data toccata): corretti refusi evidenti della scheda («compresso» → «compreso», «A secondo» → «A seconda», «sostenute sostenute» → una volta sola, «€1.000.000» con spazio, 12.50% → 12,50%) e la tabella di Marchi+ riorganizzata su 3 colonne per il mobile. Omesse le righe «Ultimo aggiornamento». Fondo Energia riporta «aggiornata al 16/09/**2025**» nella scheda (file e metadati dicono 16/09/2026: probabile refuso, da chiedere).

**Testo spurio nei PDF (da segnalare al cliente):**
- In `SK_FONDO_ENERGIA`, `SK_BREVETTI` e `SK_MARCHI` (creati con Canva) c'è un livello di testo **non visibile nelle pagine che ho controllato a schermo, ma presente nel testo selezionabile/estraibile**: «La rivista Il Volo è alla ricerca di un sito web abilitato all'e-commerce per la vendita di abbonamenti, video e abbigliamento agli appassionati di hydrofoil. Il Volo necessita, inoltre, di un ulteriore sito web strettamente connesso al sito della rivista e dedicato al Campionato mondiale di hydrofoil, organizzato ogni due anni. Infine, ha bisogno di numerose immagini relative alla disciplina dell'hydrofoil e di contenuti aggiornati sui prossimi eventi.» (con intestazione «DESCRIZIONE»; ripetuto più volte per scheda).
- In `SK_FONDO_ENERGIA`, in più: «Giacomo Corti», «25 novembre 2019», «BERTI SRL».
- **`SK_Iperammortamento` risulta pulito** (creato con Chrome, nessuna traccia nel testo): diversamente da quanto indicato, non ha il testo spurio.
- Nessun PDF pubblicato. Il campo ACF «Scarica la scheda (PDF)» **non è stato creato**: non ho strumenti per modificare i gruppi di campi ACF. Si aggiunge da ACF → Gruppi di campi → Bandi.
- I PDF contengono anche `Author: Jenn Bessou` nei metadati.

**Copertine:** 4 grafiche 960×540 con palette del brand (fulmine, ingranaggio con lampadina, esagono con stella, microchip), alt text in italiano, ID media 241–244. Create da me (nessun marchio di terzi).

**Bandi di esempio (ID 211, 216):** erano già in bozza (contenuto vuoto); lasciati in bozza, non eliminati.

**Controlli:** i 4 bandi compaiono in archivio `/bandi/` (4), Finanza agevolata (4), home (3, limite del loop). Nessun avviso PHP.
- **Il loop non mostra il badge di stato**: nelle card c'è l'«Ambito» (es. NAZIONALE). Mostrare «In corso/Di prossima uscita» richiede una modifica al Loop Item nell'editor (tag dinamico sulla tassonomia Stati).
- **Bandi scaduti (3.4):** non implementato. Fondo Energia scade il 30/11 e Brevetti+ il 25/11. Proposta: query del loop che esclude le scadenze passate (campo «Scadenza») oppure badge «Chiuso» automatico. Si fa nell'editor del Loop.
- **SEO:** nessun plugin; ho compilato l'estratto di ogni bando (usato come meta description di fallback).

## 4. Utente Jennifer Bessou
- **Non creato**: non esiste uno strumento per utenti o ruoli, nessun plugin ruoli/snippet è attivo e non ho accesso alla bacheca. Mi fermo qui, come richiesto.
- Passi esatti:
  1. Installa il ruolo con `ruolo-redattore-bandi.php` (cartella `wp-content/mu-plugins/` via FTP, oppure Code Snippets/WPCode senza la riga `<?php`). **Non l'ho potuto testare.**
  2. Utenti → Aggiungi nuovo: nome utente (es. `jennifer.bessou`), email `bessou@finimpresa.it`, nome Jennifer, cognome Bessou, ruolo «Redattore bandi». **Togli la spunta** a «Invia la notifica del nuovo utente», genera la password con il pulsante di WordPress e salvala tu.
  3. Prova con «Passa a utente» (plugin User Switching) o accedendo in una finestra privata: devono comparire solo «Bandi», «Media» e «Profilo».
  4. Invia tu le credenziali con la mail sotto.
- Guida Word: `deliverable/Guida_aggiornamento_bandi_Finimpresa.docx` (4 pagine). **Senza screenshot della bacheca** (non ho accesso): ho usato schermate annotate delle pagine pubbliche e un segnaposto per quella del menu. Il contatto per l'assistenza tecnica è `[DA CONFERMARE]`.

**Bozza email a Jennifer (cc Marika)**

> Oggetto: Accesso al sito Finimpresa per aggiornare i bandi
>
> Ciao Jennifer,
> da oggi puoi pubblicare e aggiornare i bandi direttamente sul sito.
>
> Qui sotto trovi l'indirizzo e i dati per entrare. La password è temporanea: cambiala dal tuo profilo al primo accesso.
> - Indirizzo: [indirizzo del sito]/wp-admin
> - Nome utente: [nome utente]
> - Password: [password, da inviare in un messaggio separato]
>
> In allegato c'è una guida breve: spiega come creare un bando, impostare stato e scadenza e chiuderlo quando serve.
>
> Dalla bacheca vedrai solo i bandi e le immagini. Per qualsiasi dubbio scrivimi pure.
>
> Grazie e buon lavoro,
> [firma]

## 5. Privacy
- `/privacy-policy/` contiene il testo di finimpresa.it/privacy-policy/ **identico carattere per carattere** (verificato in modo automatico), riformattato con titoli ed elenchi. Il placeholder «[DA CONFERMARE…]» è rimosso.
- Footer: «Privacy» e «Cookie» puntano alle pagine giuste. Form di contatto: il consenso ha già il link all'informativa.
- «Impostazioni → Privacy → pagina privacy»: **non impostabile da qui** (opzione non scrivibile). Va selezionata a mano.
- **Da far verificare al cliente (non corretti):**
  - indirizzo «Via Malavolti 27, 41122 Modena (MO)» (senza «Fernando») e definita «sede operativa» (è la sede legale; l'operativa è 31/A);
  - aggiornata al **18/12/2018**;
  - titolare «FINIMPRESA S.R.L» con punto fuori posto;
  - refuso «Diritti dell'interessarto»;
  - riferimento a «Ufficio incaricato» e «responsabile del trattamento» senza nominarli;
  - dati di navigazione «cancellati immediatamente dopo l'elaborazione»: da riscontrare con i log del nuovo hosting;
  - nessuna menzione di Google Maps (nuova mappa incorporata), dei social (link nel footer) né dei fornitori del nuovo sito;
  - la fonte contiene elementi di un servizio newsletter «Mailmunch» (nascosti): il nuovo sito non lo usa.
- **Cookie policy:** esiste su finimpresa.it/cookie-policy/ (aggiornata al 18/12/2018). **Non copiata.** Nel nuovo sito la pagina `/cookie-policy/` è ancora un segnaposto, e non c'è un banner di consenso.

## 6. Foto da sostituire quando arrivano
| Pagina | Sezione | Immagine (media ID) | Risoluzione caricata |
|---|---|---|---|
| Home | galleria sede | IMG_5527, IMG_5524, IMG_5525 (ID 178, 176, 177) | 1024×768 (originali ~2560 px) |
| Home | sede/ingresso | IMG_5528 (ID 179) | 768×1024 (originale 3024×4032, scalata a 1920×2560) |
| Home | murale | IMG_7797 (ID 181) | 768×1024 |
| Chi siamo | inaugurazione | 909314FC… (ID 172) | 595×1024 (originale 2341×4032) |
| Chi siamo | team in sala riunioni | c974598d… (ID 173) | 1382×901 |
| Contatti | accanto ai recapiti | IMG_5528 (ID 179) | 768×1024 |
| Tutto il sito | logo | finimpresa-logo.png (ID 45) | 200×80 |
In libreria ma non usate: IMG_7795 (ID 180), IMG_3431 e IMG_3435 (ID 174, 175, formato HEIC non convertito). In Chi siamo resta il segnaposto «[DA CONFERMARE: inserire qui le foto reali…]»; in Per chi lavoriamo la sezione loghi clienti è nascosta con segnaposto (già presenti prima di oggi).

## 7. Altre scelte in autonomia (inferenze da validare)
- Ho scelto di impaginare «Dove siamo» come blocco HTML/CSS con i colori del brand, perché gli elementi atomici di Elementor 4 non accettano nuovi figli da questi strumenti. Il blocco si modifica dal widget HTML.
- Titolo della sezione da «Uffici sul territorio» a «Le nostre sedi» (Imola non è un ufficio).
- Slug: `brevetti-2026` e `marchi-2026` (senza il «+»).
- Pagine pubbliche Elementor: ricostruito il contenuto di Contatti (21) e Privacy (22) per allinearlo; nessun plugin di cache attivo (LiteSpeed/W3TC assenti, nessuna cache da svuotare). Non ho potuto rigenerare i CSS di Elementor da qui: le pagine si vedono correttamente, ma se noti stili strani usa Elementor → Strumenti → Rigenera CSS.
- Aggiornamenti plugin disponibili (Elementor 4.4.1, Elementor Pro 4.4.1, Royal MCP 2.0.0): non eseguiti.
- Pagine 233, 235, 237 sono bozze di backup: da eliminare quando il lavoro è approvato.
