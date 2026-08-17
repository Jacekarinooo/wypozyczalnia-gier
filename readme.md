<div align="center">

# 🎮 Wypożyczalnia Gier Video

**Kompleksowy system webowy do zarządzania wypożyczalnią gier wideo, bazą klientów, nośnikami i transakcjami.**

[![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Apache](https://img.shields.io/badge/Server-Apache%20%2F%20XAMPP-D22128?style=for-the-badge&logo=apache&logoColor=white)](https://www.apachefriends.org/)
[![JavaScript](https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)](https://developer.mozilla.org/en-US/docs/Web/JavaScript)
[![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)](https://developer.mozilla.org/en-US/docs/Web/HTML)
[![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)](https://developer.mozilla.org/en-US/docs/Web/CSS)
[![GitHub Stars](https://img.shields.io/github/stars/Jacekarino/wypozyczalnia-gier?style=for-the-badge&logo=github&color=EAB308)](https://github.com/Jacekarino/wypozyczalnia-gier/stargazers)
[![GitHub Forks](https://img.shields.io/github/forks/Jacekarino/wypozyczalnia-gier?style=for-the-badge&logo=github&color=6366F1)](https://github.com/Jacekarino/wypozyczalnia-gier/network/members)
[![GitHub Issues](https://img.shields.io/github/issues/Jacekarino/wypozyczalnia-gier?style=for-the-badge&logo=github&color=EC4899)](https://github.com/Jacekarino/wypozyczalnia-gier/issues)
[![PRs Welcome](https://img.shields.io/badge/PRs-Welcome-22C55E?style=for-the-badge&logo=github)](https://github.com/Jacekarino/wypozyczalnia-gier/pulls)
[![License: MIT](https://img.shields.io/badge/License-MIT-3B82F6?style=for-the-badge&logo=open-source-initiative&logoColor=white)](license.txt)

<br />

<p align="center">
  <img src="https://raw.githubusercontent.com/Jacekarino/wypozyczalnia-gier/main/thumbnail.png" alt="Wypożyczalnia Gier Video Interface Preview" width="720" />
</p>
<br />

</div>

---

## 🌟 Overview / Przegląd

**Wypożyczalnia Gier Video** to kompletna aplikacja internetowa typu CRUD (Create, Read, Update, Delete) przeznaczona do kompleksowej obsługi punktu wynajmu gier komputerowych i konsolowych.

System łączy relacyjną bazę danych MySQL z dynamicznym panelem pracowniczym napisanym w PHP. Umożliwia rejestrację i ewidencję klientów, katalogowanie tytułów gier z podziałem na platformy sprzętowe, zarządzanie fizycznymi egzemplarzami płyt/kartridży, a także rejestrowanie wypożyczeń, zwrotów i generowanie raportów finansowo-statystycznych.

---

## ✨ Features / Funkcjonalności

- 📀 **Zarządzanie Katalogiem Gier & Platform** — Wprowadzanie, edycja oraz usuwanie tytułów gier, platform (PlayStation, Xbox, Nintendo Switch, PC) oraz kategorii gatunkowych.
- 📦 **Ewidencja Fizycznych Egzemplarzy** — Precyzyjne śledzenie stanu magazynowego, unikalnych identyfikatorów nośników oraz ich bieżącej dostępności.
- 👥 **Kartoteka Klientów** — Pełna baza danych klientów wypożyczalni z historią aktywności, danymi kontaktowymi i statusem wypożyczeń.
- 🔄 **Moduł Wypożyczeń i Zwrotów** — Intuicyjny formularz rejestracji wypożyczenia gry na dany okres wraz z obsługą przyjmowania zwrotów i kalkulacją opłat.
- 📊 **Raporty & Zestawienia** — Generowanie podsumowań aktualnie wypożyczonych gier, zaległości terminowych oraz statystyk popularności poszczególnych tytułów.
- 🔐 **Autoryzacja Pracowników** — Panel logowania i rejestracji użytkowników zabezpieczający dostęp do operacji administracyjnych.
- 🌗 **Personalizacja Wyglądu (Dark / Light)** — Wbudowany przełącznik motywu ciemnego i jasnego z automatycznym zapisem preferencji w przeglądarce.

---

## 🛠️ Architektura i Stack Technologiczny

| Warstwa | Technologie | Rola w projekcie |
| :--- | :--- | :--- |
| **Backend & Logika Biznesowa** | PHP 8.0+ (Procedural / Prepared Statements) | Przetwarzanie żądań, operacje CRUD, walidacja i autoryzacja |
| **Baza Danych** | MySQL / MariaDB (InnoDB, Foreign Keys) | Relacyjne przechowywanie danych o grach, egzemplarzach i transakcjach |
| **Frontend & UI** | Semantyczny HTML5, Dedykowany CSS3, JavaScript (DOM) | Interfejs pracownika, formularze, tabele danych i przełącznik motywu |
| **Środowisko Uruchomieniowe** | Apache HTTP Server / XAMPP Stack | Lokalny serwer WWW i baza danych na środowisku deweloperskim |

---

## 💻 Getting Started / Uruchomienie Lokalne

Aplikacja wymaga środowiska z obsługą serwera Apache oraz bazy MySQL (np. pakiet **XAMPP** lub **WampServer**).

### 1. Sklonuj repozytorium
```bash
git clone https://github.com/Jacekarino/wypozyczalnia-gier.git
```

### 2. Konfiguracja w XAMPP

1. Uruchom panel sterowania **XAMPP Control Panel** i włącz moduły **Apache** oraz **MySQL**.
2. Skopiuj katalog `wypozyczalnia` do folderu serwera WWW:
   ```text
   C:\xampp\htdocs\wypozyczalnia
   ```
3. Otwórz w przeglądarce panel bazy danych: [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/).
4. Utwórz nową bazę danych o nazwie `wypozyczalnia`.
5. W zakładce **Import** wskaż plik schematu:
   ```text
   wypozyczalnia/wypozyczalnia.sql
   ```
6. Otwórz aplikację w przeglądarce pod adresem:
   ```text
   http://localhost/wypozyczalnia/
   ```

---

## 📂 Struktura Projektu

```text
wypozyczalnia-gier/
├── wypozyczalnia/
│   ├── baza.php                 # Moduł połączenia z bazą danych MySQL
│   ├── diagram.png              # Schemat relacji bazy danych ERD
│   ├── index.php                # Strona główna panelu administracyjnego
│   ├── login.php                # Panel logowania pracownika
│   ├── logout.php               # Wylogowanie z systemu
│   ├── register.php             # Rejestracja nowego konta pracowniczego
│   ├── wypozycz.php             # Moduł rejestracji wypożyczenia
│   ├── zwroc.php                # Moduł rejestracji zwrotu
│   ├── raport.php               # Raporty i statystyki wypożyczeń
│   ├── wyswietl.php             # Przeglądanie bazy gier i egzemplarzy
│   ├── wprowadz_*.php           # Formularze dodawania (produkt, egzemplarz, klient, platforma)
│   ├── mod_*.php                # Formularze edycji rekordów
│   ├── kasuj_*.php              # Skrypty usuwania rekordów
│   ├── styl.css                 # Style arkusza CSS i responsywność
│   ├── theme.js                 # Skrypt obsługi motywu Dark / Light
│   └── wypozyczalnia.sql        # Zrzut struktury tabel i przykładowych danych
├── thumbnail.png                # Zrzut ekranu aplikacji
├── license.txt                  # Licencja MIT
└── readme.md                    # Dokumentacja techniczna projektu
```

---

## 🤝 Contributing / Wkład w projekt

Wszelkie propozycje usprawnień, zgłoszenia problemów oraz Pull Requesty są mile widziane!

1. Sforkuj projekt (**Fork**)
2. Stwórz swoją gałąź funkcjonalną (`git checkout -b feature/NowaFunkcja`)
3. Zatwierdź zmiany (`git commit -m 'Dodano nową funkcję'`)
4. Wypchnij gałąź na GitHub (`git push origin feature/NowaFunkcja`)
5. Otwórz **Pull Request**

---

## 📬 Kontakt

**Jacek Kowalczyk**
- 📧 Email: [jacekarino@duck.com](mailto:jacekarino@duck.com)
- 🐙 Profil GitHub: [@Jacekarino](https://github.com/Jacekarino)

---

## 📄 Licencja

Projekt dystrybuowany na licencji **MIT**. Szczegółowe informacje znajdują się w pliku [`license.txt`](license.txt).

---

<div align="center">

Made with ♡ by [**Jacekarino**](https://github.com/Jacekarino)

</div>