# LMSBalanceOnDay - Plugin dla LMS

Plugin do generowania raportów sald klientów na wybrany dzień z możliwością eksportu do HTML/PDF.

## Funkcjonalność

- **Wybór dowolnej daty** - możliwość wyboru daty, na którą chcemy wygenerować raport sald
- **Lista sald klientów** - wyświetlenie wszystkich klientów z niezerowym saldem na wybraną datę
- **Podsumowanie** - statystyki pokazujące liczbę klientów z saldem dodatnim, ujemnym i zerowym
- **Export do HTML/PDF** - możliwość wyeksportowania raportu do pliku HTML, który można wydrukować lub zapisać jako PDF bezpośrednio z przeglądarki

## Instalacja

1. **Skopiuj plugin do katalogu plugins LMS:**
   ```bash
   cd /ścieżka/do/lms/plugins
   # Plugin powinien być w katalogu LMSBalanceOnDay
   ```

2. **Aktywuj plugin w pliku konfiguracyjnym LMS** (`lms.ini`):
   ```ini
   [phpui]
   # ... inne ustawienia ...
   plugins = "LMSBalanceOnDay"
   ```

   Jeśli masz już inne pluginy, dodaj je po przecinku:
   ```ini
   plugins = "LMSRaportToAccountant,LMSBalanceOnDay"
   ```

3. **Wyczyść cache szablonów:**
   ```bash
   rm -rf /ścieżka/do/lms/templates_c/*
   ```

4. **Zaloguj się ponownie do LMS** - plugin powinien być widoczny w menu Finanse -> Balance On Day

## Użytkowanie

### Generowanie raportu

1. Przejdź do menu **Finanse** -> **Balance On Day**
2. Wybierz datę, na którą chcesz wygenerować raport sald (domyślnie dzisiejsza data)
3. Kliknij **"Generate Report"**
4. System wyświetli listę wszystkich klientów z niezerowym saldem wraz z:
   - Nazwą klienta
   - Adresem
   - Miastem
   - Kodem pocztowym
   - NIP-em
   - Saldem na wybraną datę

### Eksport do PDF

1. Po wygenerowaniu raportu kliknij przycisk **"Export to HTML/PDF"**
2. Otworzy się nowa karta przeglądarki z raportem w formacie HTML
3. Możesz teraz:
   - **Wydrukować raport** - kliknij przycisk "Print / Save as PDF" lub użyj Ctrl+P
   - **Zapisać jako PDF** - w oknie drukowania wybierz "Zapisz jako PDF"
   - **Wydrukować na drukarce** - wybierz drukarkę w oknie drukowania

## Szczegóły techniczne

### Struktura plików

```
LMSBalanceOnDay/
├── LMSBalanceOnDay.php           # Główny plik pluginu
├── handlers/
│   └── BalanceOnDayInitHandler.php  # Handler inicjalizacji
├── modules/
│   └── balanceonday.php          # Moduł obsługi logiki
├── templates/
│   ├── balanceonday.html         # Szablon głównej strony
│   └── balanceonday_export.html  # Szablon eksportu do HTML/PDF
└── README.md                      # Ten plik
```

### Działanie

Plugin wykorzystuje funkcję `GetCustomerBalance($customerid, $timestamp)` z LMS API do obliczania salda każdego klienta na wybraną datę.

Data jest konwertowana na timestamp (23:59:59 wybranego dnia), co pozwala na uwzględnienie wszystkich operacji wykonanych w ciągu tego dnia.

### Uprawnienia

Plugin tworzy nowe uprawnienie `balance_on_day`, które kontroluje dostęp do modułu. Domyślnie jest ono zabronione - administrator musi je przyznać użytkownikom w konfiguracji uprawnień LMS.

## Wymagania

- LMS w wersji 1.11 lub nowszej
- PHP 7.0 lub nowsze
- Przeglądarka obsługująca drukowanie do PDF (Chrome, Firefox, Edge, Safari)

## Autor

Plugin LMS - PRO-Admin.pl

## Licencja

GNU General Public License Version 2
