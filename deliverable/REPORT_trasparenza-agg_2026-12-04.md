# Finimpresa – aggiornamento Trasparenza (04/12/2026): stato e dati letti

## Stato
**Modifiche allo staging NON eseguite.** L'MCP WordPress «Finimpresa» risulta connesso ma senza strumenti caricabili, quindi non ho potuto verificare `wp_get_site_info`, cercare i media, fare backup né modificare pagine. Nessuna modifica fatta (solo lettura pubblica del sito). Gli altri MCP WordPress in sessione sono di siti diversi e non sono stati toccati.

## Dati letti nei nuovi documenti (scaricati in `assets/finimpresa/clienti-2026-12-04/`)
| Documento | File | Dati |
|---|---|---|
| Contratto aggiornato | `FINIMPRESA-contratto-mediazione-1.pdf` (614 KB, 9 pp.) | **Rev. n. 16 del 27/11/2026** (invariata). **Capitale sociale € 51.000,00 i.v.** (corretto: prima 100.000). Unica altra differenza col precedente: le date di stampa a piè pagina sono «Modena 3/12/2026» (prima 2/12) |
| Tassi soglia | `cs-rilevazione-trim-antiusura-30.09.2026.pdf` (185 KB, 2 pp.) | Comunicato stampa Banca d'Italia, **Roma, 30 settembre 2026**: TEGM **rilevati nel secondo trimestre 2026**; **tassi soglia validi per il quarto trimestre 2026**. Il documento non indica date di inizio/fine: non le ho dedotte |
| ABF in parole semplici | `abf-in-parole-semplici-2.pdf` (1,5 MB, 16 pp.) | Titolo «ABF IN PAROLE SEMPLICI». Nessuna edizione nel testo; metadati: InDesign, creato il 26/02/2026 |
| Guida all'utilizzo del Portale ABF | `Guida-utilizzo-Portale-ABF-1.pdf` (5,6 MB, 31 pp.) | Titolo «GUIDA ALL'UTILIZZO DEL PORTALE ABF». Nessuna edizione nel testo; metadati: InDesign, creato il 24/02/2026 |

**Attenzione al titolo del PDF tassi soglia**: la richiesta propone «rilevazione al 30/09/2026», ma il documento è del 30/09 e **le soglie valgono per il IV trimestre 2026** (rilevazione del II trimestre). Titolo suggerito per la card: «Tassi soglia antiusura – validi per il quarto trimestre 2026 (comunicato Banca d'Italia del 30/09/2026)».

## Capitale sociale
Controllo sul sito pubblico (sola lettura): il footer mostra già **«Capitale sociale € 51.000 i.v.»** su Home, Chi siamo, Contatti, Trasparenza, Privacy (nessuna correzione necessaria nel footer). **Resta da correggere** il segnaposto «[DA CONFERMARE: … 51.000 … 100.000,00]» nel blocco «Chi siamo» della pagina Trasparenza → «€ 51.000 i.v.». La privacy policy del sito non riporta il capitale sociale. Dati strutturati Yoast: Yoast non è installato.

## Media Library
Nella cartella 2026/12 risultano raggiungibili: contratto vecchio (`FINIMPRESA-contratto-mediazione.pdf`, 604 KB) e nuovo (`-1`, 614 KB). Altri duplicati ipotizzati (`abf-in-parole-semplici` senza suffisso, `Guida-utilizzo-Portale-ABF` senza `-1`) non esistono. Il vecchio contratto va **scollegato** da Trasparenza e lasciato in libreria (decisione tua).

## Punti ancora aperti da girare alla cliente (verificati sul nuovo contratto)
- Nel contratto resta `www.finimpresa.in` (intestazione e firme).
- Restano i campi stampati con `€ -`, `0,00`, `% 0,00`, `0`.
- Date automatiche («Modena 3/12/2026» nel contratto; nel Foglio Informativo e nella privacy clienti erano 1/12 e 02/12/2026).
- Lettere i) e l) dell'informativa privacy clienti, contenuti Whistleblowing (pagina in bozza), bollino OAM, capitale sociale ora coerente (51.000) tra Foglio, footer e contratto.

## Da fare quando l'MCP Finimpresa torna disponibile
1. Backup/copia di sicurezza della pagina 257 (Trasparenza).
2. Foglio Informativo in cima come documento principale + frase di raccordo; rimuovere il segnaposto Principali Norme di Trasparenza (inferenza da confermare); capitale sociale € 51.000 i.v.
3. Collegare `FINIMPRESA-contratto-mediazione-1.pdf` (604 → 614 KB) al posto del vecchio.
4. Card tassi soglia con il PDF (185 KB); card ABF per le due guide (1,5 MB e 5,6 MB); nota interna «aggiornare ogni trimestre».
5. Ancora `#abf` e link alle guide in Reclami; compilare titolo/alt/descrizione dei 4 file in libreria; verifica desktop/mobile.
