-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 23 Nov 2026 pada 09.02
-- Versi server: 10.11.16-MariaDB
-- Versi PHP: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `koperativa_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `activity_log`
--

CREATE TABLE `activity_log` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `log_name` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `subject_type` varchar(255) DEFAULT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `event` varchar(255) DEFAULT NULL,
  `causer_type` varchar(255) DEFAULT NULL,
  `causer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `attribute_changes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`attribute_changes`)),
  `properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`properties`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `branches`
--

CREATE TABLE `branches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `municipality` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `phone` varchar(255) NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `manager_name` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `branches`
--

INSERT INTO `branches` (`id`, `code`, `name`, `municipality`, `address`, `phone`, `latitude`, `longitude`, `manager_name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'DIL-01', 'Sede Prinsipál Dili', 'Dili', 'Av. Nicolau Lobato, Comoro, Dili, Timor-Leste', '+670 77234567', -8.5568600, 125.5603100, 'Mario da Costa Gusmão', 1, '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(2, 'BAU-01', 'Sukursál Baucau', 'Baucau', 'Rúa Vila Nova, Baucau Kota, Timor-Leste', '+670 77345678', -8.4632000, 126.4526000, 'Maria de Fátima dos Santos', 1, '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(3, 'ERM-01', 'Sukursál Ermera', 'Ermera', 'Estrada Gleno-Letefoho, Gleno Vila, Ermera, Timor-Leste', '+670 77456789', -8.7231000, 125.4332000, 'Antonio Pereira Soares', 1, '2026-11-19 22:13:30', '2026-11-19 22:13:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `chart_of_accounts`
--

CREATE TABLE `chart_of_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` enum('asset','liability','equity','revenue','expense') NOT NULL,
  `normal_balance` enum('debit','credit') NOT NULL,
  `is_system` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `chart_of_accounts`
--

INSERT INTO `chart_of_accounts` (`id`, `code`, `name`, `type`, `normal_balance`, `is_system`, `created_at`, `updated_at`) VALUES
(1, '1-101', 'Kaixa Sukursál (Cash on Hand)', 'asset', 'debit', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(2, '1-102', 'Banku BNCTL Sukursál', 'asset', 'debit', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(3, '1-201', 'Piutang Kréditu Membru (Loan Receivables)', 'asset', 'debit', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(4, '1-202', 'Rezerva ba Kréditu Dúvida (Allowance for Bad Debt)', 'asset', 'credit', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(5, '2-101', 'Poupança Prinsipál (Pokok)', 'liability', 'credit', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(6, '2-102', 'Poupança Obrigatória (Wajib)', 'liability', 'credit', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(7, '2-103', 'Poupança Voluntária (Sukarela)', 'liability', 'credit', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(8, '2-104', 'Depózitu a Prazu (Berjangka)', 'liability', 'credit', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(9, '3-101', 'Kapitál Inisiál Kooperativa', 'equity', 'credit', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(10, '3-102', 'Fundu Rezerva Kooperativa', 'equity', 'credit', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(11, '3-103', 'SHU Tinan Atuál (Current Year Surplus)', 'equity', 'credit', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(12, '4-101', 'Reseita Funan Kréditu (Interest Income)', 'revenue', 'credit', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(13, '4-102', 'Reseita Administrasaun Kréditu (Admin Fee Income)', 'revenue', 'credit', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(14, '4-103', 'Reseita Multa Kréditu (Late Penalty Income)', 'revenue', 'credit', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(15, '5-101', 'Kustu Funan Poupança (Interest Expense)', 'expense', 'debit', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(16, '5-102', 'Despeza Operasionál & Saláriu', 'expense', 'debit', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cms_contents`
--

CREATE TABLE `cms_contents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `section` enum('hero','about','vision_mission','news') NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `body` longtext NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cms_contents`
--

INSERT INTO `cms_contents` (`id`, `section`, `title`, `slug`, `excerpt`, `body`, `image_path`, `is_published`, `created_at`, `updated_at`) VALUES
(1, 'hero', 'Kooperativa Poupança no Kréditu Multi-Sukursál Timor-Leste', 'hero-banner-ksp-tl', 'Hamutuk Harii Futuru Ekonómiku Família no Negósiu ho Fiar, Transparénsia, no Moeda Dólar Amerikanu ($ USD).', 'KSP Timor-Leste oferese solusaun finanseira integradu husi poupança seguru, depózitu a prazu ho rendimentu atrativu, to\'o kréditu negósiu ho prosesu lalais no taxa funan ki\'ik ba komunidade Timor-oan hotu.', NULL, 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(2, 'about', 'Kona-ba KSP Timor-Leste', 'kona-ba-ksp-tl', 'Instituisaun finanseira kooperativa ne\'ebé estabelese hodi fó benefísiu másimu ba membru sira liuhusi distribuisaun SHU justu.', 'KSP Timor-Leste harii ho vizaun atu hametin sustentabilidade ekonómiku lokál iha Timor-Leste. Ami serví membru sira iha Sede Prinsipál Dili, Sukursál Baucau, no Sukursál Ermera ho jestaun profisionál no governansa di\'ak (Good Cooperative Governance).', NULL, 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(3, 'vision_mission', 'Vizaun & Misaun Kooperativa', 'vizaun-misaun-ksp', 'Sai kooperativa kréditu líder, seguru, no modernu liu iha Timor-Leste.', 'Vizaun:\nSai Kooperativa Finanseira ne\'ebé sustentável, fiar-metin, no inovativu ba dezenvolvimentu sosio-ekonómiku povu Timor-Leste.\n\nMisaun:\n1. Fó edukasaun finanseira no haburas kultura poupar ba membru sira.\n2. Oferese kréditu ho taxa kompetitiva ba setór negósiu mikro, peqenu, no agrikultura.\n3. Implementa dijitalizasaun transparente ho relatóriu finanseiru audivel.\n4. Fahe Sobra de Rezultadu Finanseiru (SHU) secara justu tuir partisipasaun membru.', NULL, 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(4, 'news', 'KSP Lansa Fasilidade Kréditu Promosaun Kafé Ermera 2026', 'ksp-lansa-kreditu-kafe-ermera-2026', 'Pakote espesiál kréditu investimentu ho tasa funan anuitas ba agrikultór kafé iha Munisípiu Ermera.', 'Hodi apoia tempu koileta kafé tinan 2026, KSP Timor-Leste Sukursál Ermera oferese fasilidade kréditu to\'o $25,000 ho prazu to\'o tinan 5. Programa ne\'e fó kbiit ba membru agrikultór hodi hasa\'e kualidade no kuantidade esportasaun kafé orgániku.', NULL, 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(5, 'news', 'Edukasaun Finanseira: Benefísiu Fahe SHU ba Membru Kooperativa', 'edukasaun-benefisiu-shu-membru', 'Hatene lójika kalkulasaun Sobra husi Rezultadu (SHU) husi kontribuisaun poupança no emprestimu.', 'Membru kooperativa la\'os de\'it kliente, maibé mós nain ba kooperativa. Kada tinan fiskál, lukru líkidu fahe fali ba membru tuir volume média poupança no funan kréditu ne\'ebé sira selu. Ne\'e mak vantajen boot liu kooperativa kompara ho banku konvensionál.', NULL, 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `journals`
--

CREATE TABLE `journals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `journal_number` varchar(255) NOT NULL,
  `journal_date` date NOT NULL,
  `reference_type` varchar(255) DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` text NOT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `journals`
--

INSERT INTO `journals` (`id`, `branch_id`, `journal_number`, `journal_date`, `reference_type`, `reference_id`, `description`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'JRN-DIL01-2026-00001', '2026-11-20', 'SavingTransaction', 1, 'Depózitu Poupança [TRX-DEP-DIL01-20261120071332-919] - Membru: Abilio Guterres Freitas', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(2, 1, 'JRN-DIL01-2026-00002', '2026-11-20', 'SavingTransaction', 2, 'Depózitu Poupança [TRX-DEP-DIL01-20261120071332-173] - Membru: Abilio Guterres Freitas', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(3, 1, 'JRN-DIL01-2026-00003', '2026-11-20', 'SavingTransaction', 3, 'Depózitu Poupança [TRX-DEP-DIL01-20261120071332-516] - Membru: Abilio Guterres Freitas', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(4, 1, 'JRN-DIL01-2026-00004', '2026-11-20', 'SavingTransaction', 4, 'Depózitu Poupança [TRX-DEP-DIL01-20261120071332-910] - Membru: Abilio Guterres Freitas', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(5, 1, 'JRN-DIL01-2026-00005', '2026-11-20', 'Loan', 1, 'Dezemborsamentu Kréditu [LN-DIL01-2026-0001] - Membru: Abilio Guterres Freitas', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(6, 1, 'JRN-DIL01-2026-00006', '2026-11-20', 'LoanInstallment', 1, 'Pagamentu Prestasaun Kréditu [LN-DIL01-2026-0001] - Membru: Abilio Guterres Freitas', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(7, 1, 'JRN-DIL01-2026-00007', '2026-11-20', 'LoanInstallment', 2, 'Pagamentu Prestasaun Kréditu [LN-DIL01-2026-0001] - Membru: Abilio Guterres Freitas', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(8, 2, 'JRN-BAU01-2026-00001', '2026-11-20', 'SavingTransaction', 5, 'Depózitu Poupança [TRX-DEP-BAU01-20261120071332-534] - Membru: Domingos Ximenes Belo', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(9, 2, 'JRN-BAU01-2026-00002', '2026-11-20', 'SavingTransaction', 6, 'Depózitu Poupança [TRX-DEP-BAU01-20261120071332-583] - Membru: Domingos Ximenes Belo', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(10, 2, 'JRN-BAU01-2026-00003', '2026-11-20', 'Loan', 2, 'Dezemborsamentu Kréditu [LN-BAU01-2026-0001] - Membru: Domingos Ximenes Belo', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(11, 2, 'JRN-BAU01-2026-00004', '2026-11-20', 'LoanInstallment', 7, 'Pagamentu Prestasaun Kréditu [LN-BAU01-2026-0001] - Membru: Domingos Ximenes Belo', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(12, 3, 'JRN-ERM01-2026-00001', '2026-11-20', 'SavingTransaction', 7, 'Depózitu Poupança [TRX-DEP-ERM01-20261120071332-700] - Membru: Cancio Martins Barreto', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(13, 3, 'JRN-ERM01-2026-00002', '2026-11-20', 'SavingTransaction', 8, 'Depózitu Poupança [TRX-DEP-ERM01-20261120071332-468] - Membru: Cancio Martins Barreto', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(14, 3, 'JRN-ERM01-2026-00003', '2026-11-20', 'SavingTransaction', 9, 'Depózitu Poupança [TRX-DEP-ERM01-20261120071332-479] - Membru: Cancio Martins Barreto', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(15, 3, 'JRN-ERM01-2026-00004', '2026-11-20', 'Loan', 3, 'Dezemborsamentu Kréditu [LN-ERM01-2026-0001] - Membru: Cancio Martins Barreto', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(16, 3, 'JRN-ERM01-2026-00005', '2026-11-20', 'LoanInstallment', 19, 'Pagamentu Prestasaun Kréditu [LN-ERM01-2026-0001] - Membru: Cancio Martins Barreto', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(17, 1, 'JRN-DIL01-2026-00008', '2026-11-20', 'SavingTransaction', 10, 'Depózitu Poupança [TRX-DEP-DIL01-20261120071332-939] - Membru: Filomena da Silva Soares', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(18, 1, 'JRN-DIL01-2026-00009', '2026-11-20', 'SavingTransaction', 11, 'Depózitu Poupança [TRX-DEP-DIL01-20261120071332-505] - Membru: Filomena da Silva Soares', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(19, 1, 'JRN-DIL01-2026-00010', '2026-11-20', 'SavingTransaction', 12, 'Depózitu Poupança [TRX-DEP-DIL01-20261120071332-506] - Membru: Filomena da Silva Soares', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(20, 1, 'JRN-DIL01-2026-00011', '2026-11-20', 'SavingTransaction', 13, 'Depózitu Poupança [TRX-DEP-DIL01-20261120071332-862] - Membru: Zeferino dos Reis Tilman', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(21, 1, 'JRN-DIL01-2026-00012', '2026-11-20', 'SavingTransaction', 14, 'Depózitu Poupança [TRX-DEP-DIL01-20261120071332-483] - Membru: Zeferino dos Reis Tilman', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(22, 1, 'JRN-DIL01-2026-00013', '2026-11-20', 'SavingTransaction', 15, 'Depózitu Poupança [TRX-DEP-DIL01-20261120071332-683] - Membru: Zeferino dos Reis Tilman', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(23, 2, 'JRN-BAU01-2026-00005', '2026-11-20', 'SavingTransaction', 16, 'Depózitu Poupança [TRX-DEP-BAU01-20261120071332-659] - Membru: Jacinta da Costa Amaral', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(24, 2, 'JRN-BAU01-2026-00006', '2026-11-20', 'SavingTransaction', 17, 'Depózitu Poupança [TRX-DEP-BAU01-20261120071332-370] - Membru: Jacinta da Costa Amaral', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(25, 2, 'JRN-BAU01-2026-00007', '2026-11-20', 'SavingTransaction', 18, 'Depózitu Poupança [TRX-DEP-BAU01-20261120071332-630] - Membru: Jacinta da Costa Amaral', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(26, 2, 'JRN-BAU01-2026-00008', '2026-11-20', 'SavingTransaction', 19, 'Depózitu Poupança [TRX-DEP-BAU01-20261120071332-857] - Membru: Bernardo Freitas da Silva', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(27, 2, 'JRN-BAU01-2026-00009', '2026-11-20', 'SavingTransaction', 20, 'Depózitu Poupança [TRX-DEP-BAU01-20261120071332-686] - Membru: Bernardo Freitas da Silva', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(28, 2, 'JRN-BAU01-2026-00010', '2026-11-20', 'SavingTransaction', 21, 'Depózitu Poupança [TRX-DEP-BAU01-20261120071332-885] - Membru: Bernardo Freitas da Silva', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(29, 3, 'JRN-ERM01-2026-00006', '2026-11-20', 'SavingTransaction', 22, 'Depózitu Poupança [TRX-DEP-ERM01-20261120071332-967] - Membru: Lurdes de Jesus Salsinha', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(30, 3, 'JRN-ERM01-2026-00007', '2026-11-20', 'SavingTransaction', 23, 'Depózitu Poupança [TRX-DEP-ERM01-20261120071332-846] - Membru: Lurdes de Jesus Salsinha', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(31, 3, 'JRN-ERM01-2026-00008', '2026-11-20', 'SavingTransaction', 24, 'Depózitu Poupança [TRX-DEP-ERM01-20261120071332-244] - Membru: Lurdes de Jesus Salsinha', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(32, 3, 'JRN-ERM01-2026-00009', '2026-11-20', 'SavingTransaction', 25, 'Depózitu Poupança [TRX-DEP-ERM01-20261120071332-478] - Membru: Tomas Pinto de Araujo', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(33, 3, 'JRN-ERM01-2026-00010', '2026-11-20', 'SavingTransaction', 26, 'Depózitu Poupança [TRX-DEP-ERM01-20261120071332-172] - Membru: Tomas Pinto de Araujo', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(34, 3, 'JRN-ERM01-2026-00011', '2026-11-20', 'SavingTransaction', 27, 'Depózitu Poupança [TRX-DEP-ERM01-20261120071332-630] - Membru: Tomas Pinto de Araujo', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(35, 1, 'JRN-DIL01-2026-00014', '2026-11-20', 'SavingTransaction', 28, 'Depózitu Poupança [TRX-DEP-DIL01-20261120071341-293] - Membru: Abilio Guterres Freitas', 3, '2026-11-19 22:13:41', '2026-11-19 22:13:41'),
(36, 1, 'JRN-DIL01-2026-00015', '2026-11-20', 'SavingTransaction', 29, 'Levantamentu Poupança [TRX-WTH-DIL01-20261120071341-912] - Membru: Abilio Guterres Freitas', 3, '2026-11-19 22:13:41', '2026-11-19 22:13:41'),
(37, 1, 'JRN-DIL01-2026-00016', '2026-11-23', 'SavingTransaction', 30, 'Depózitu Poupança [TRX-DEP-DIL01-20261123023122-829] - Membru: Abilio Guterres Freitas', 1, '2026-11-22 17:31:22', '2026-11-22 17:31:22'),
(38, 1, 'JRN-DIL01-2026-00017', '2026-11-23', 'SavingTransaction', 31, 'Depózitu Poupança [TRX-DEP-DIL01-20261123023122-377] - Membru: Filomena da Silva Soares', 1, '2026-11-22 17:31:22', '2026-11-22 17:31:22'),
(39, 1, 'JRN-DIL01-2026-00018', '2026-11-23', 'SavingTransaction', 32, 'Depózitu Poupança [TRX-DEP-DIL01-20261123023122-496] - Membru: Zeferino dos Reis Tilman', 1, '2026-11-22 17:31:22', '2026-11-22 17:31:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `journal_details`
--

CREATE TABLE `journal_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `journal_id` bigint(20) UNSIGNED NOT NULL,
  `coa_id` bigint(20) UNSIGNED NOT NULL,
  `debit` decimal(15,2) NOT NULL DEFAULT 0.00,
  `credit` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `journal_details`
--

INSERT INTO `journal_details` (`id`, `journal_id`, `coa_id`, `debit`, `credit`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 100.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(2, 1, 5, 0.00, 100.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(3, 2, 1, 50.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(4, 2, 6, 0.00, 50.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(5, 3, 1, 500.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(6, 3, 7, 0.00, 500.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(7, 4, 1, 250.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(8, 4, 7, 0.00, 250.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(9, 5, 3, 1000.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(10, 5, 1, 0.00, 990.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(11, 5, 12, 0.00, 10.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(12, 6, 1, 181.67, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(13, 6, 3, 0.00, 166.67, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(14, 6, 12, 0.00, 15.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(15, 7, 1, 181.67, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(16, 7, 3, 0.00, 166.67, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(17, 7, 12, 0.00, 15.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(18, 8, 1, 100.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(19, 8, 5, 0.00, 100.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(20, 9, 1, 400.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(21, 9, 7, 0.00, 400.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(22, 10, 3, 3500.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(23, 10, 1, 0.00, 3447.50, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(24, 10, 12, 0.00, 52.50, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(25, 11, 1, 335.42, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(26, 11, 3, 0.00, 291.67, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(27, 11, 12, 0.00, 43.75, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(28, 12, 1, 150.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(29, 12, 5, 0.00, 150.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(30, 13, 1, 1200.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(31, 13, 7, 0.00, 1200.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(32, 14, 1, 2000.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(33, 14, 8, 0.00, 2000.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(34, 15, 3, 10000.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(35, 15, 1, 0.00, 9800.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(36, 15, 12, 0.00, 200.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(37, 16, 1, 470.73, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(38, 16, 3, 0.00, 370.73, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(39, 16, 12, 0.00, 100.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(40, 17, 1, 50.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(41, 17, 5, 0.00, 50.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(42, 18, 1, 20.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(43, 18, 6, 0.00, 20.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(44, 19, 1, 280.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(45, 19, 7, 0.00, 280.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(46, 20, 1, 50.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(47, 20, 5, 0.00, 50.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(48, 21, 1, 20.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(49, 21, 6, 0.00, 20.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(50, 22, 1, 168.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(51, 22, 7, 0.00, 168.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(52, 23, 1, 50.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(53, 23, 5, 0.00, 50.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(54, 24, 1, 20.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(55, 24, 6, 0.00, 20.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(56, 25, 1, 169.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(57, 25, 7, 0.00, 169.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(58, 26, 1, 50.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(59, 26, 5, 0.00, 50.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(60, 27, 1, 20.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(61, 27, 6, 0.00, 20.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(62, 28, 1, 58.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(63, 28, 7, 0.00, 58.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(64, 29, 1, 50.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(65, 29, 5, 0.00, 50.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(66, 30, 1, 20.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(67, 30, 6, 0.00, 20.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(68, 31, 1, 142.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(69, 31, 7, 0.00, 142.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(70, 32, 1, 50.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(71, 32, 5, 0.00, 50.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(72, 33, 1, 20.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(73, 33, 6, 0.00, 20.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(74, 34, 1, 213.00, 0.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(75, 34, 7, 0.00, 213.00, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(76, 35, 1, 50.00, 0.00, '2026-11-19 22:13:41', '2026-11-19 22:13:41'),
(77, 35, 7, 0.00, 50.00, '2026-11-19 22:13:41', '2026-11-19 22:13:41'),
(78, 36, 7, 25.00, 0.00, '2026-11-19 22:13:41', '2026-11-19 22:13:41'),
(79, 36, 1, 0.00, 25.00, '2026-11-19 22:13:41', '2026-11-19 22:13:41'),
(80, 37, 1, 3222.74, 0.00, '2026-11-22 17:31:22', '2026-11-22 17:31:22'),
(81, 37, 7, 0.00, 3222.74, '2026-11-22 17:31:22', '2026-11-22 17:31:22'),
(82, 38, 1, 462.66, 0.00, '2026-11-22 17:31:22', '2026-11-22 17:31:22'),
(83, 38, 7, 0.00, 462.66, '2026-11-22 17:31:22', '2026-11-22 17:31:22'),
(84, 39, 1, 314.61, 0.00, '2026-11-22 17:31:22', '2026-11-22 17:31:22'),
(85, 39, 7, 0.00, 314.61, '2026-11-22 17:31:22', '2026-11-22 17:31:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `loans`
--

CREATE TABLE `loans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `loan_product_id` bigint(20) UNSIGNED NOT NULL,
  `loan_number` varchar(255) NOT NULL,
  `principal_amount` decimal(15,2) NOT NULL,
  `interest_rate` decimal(5,2) NOT NULL,
  `interest_method` enum('flat','effective','annuity') NOT NULL,
  `tenor_months` int(10) UNSIGNED NOT NULL,
  `admin_fee_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_interest` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_payable` decimal(15,2) NOT NULL DEFAULT 0.00,
  `remaining_principal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `purpose` text NOT NULL,
  `status` enum('submitted','surveyed','approved','rejected','disbursed','paid_off') NOT NULL DEFAULT 'submitted',
  `collectibility` enum('lancar','kurang_lancar','diragukan','macet') NOT NULL DEFAULT 'lancar',
  `surveyed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `disbursed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `disbursed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `loans`
--

INSERT INTO `loans` (`id`, `branch_id`, `member_id`, `loan_product_id`, `loan_number`, `principal_amount`, `interest_rate`, `interest_method`, `tenor_months`, `admin_fee_amount`, `total_interest`, `total_payable`, `remaining_principal`, `purpose`, `status`, `collectibility`, `surveyed_by`, `approved_by`, `disbursed_by`, `disbursed_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'LN-DIL01-2026-0001', 1000.00, 1.50, 'flat', 6, 10.00, 90.00, 1090.00, 666.66, 'Aumenta estoke fós, mina, no nesesidade báziku iha mini-merkadu.', 'disbursed', 'lancar', 1, 1, 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(2, 2, 5, 2, 'LN-BAU01-2026-0001', 3500.00, 1.25, 'effective', 12, 52.50, 284.37, 3784.37, 3208.33, 'Sosa motor ró peska foun ho rede hodi hasa\'e rezultadu peska tasi.', 'disbursed', 'lancar', 1, 1, 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(3, 3, 8, 3, 'LN-ERM01-2026-0001', 10000.00, 1.00, 'annuity', 24, 200.00, 1297.65, 11297.65, 9629.27, 'Reabilitasaun to\'os kafé luan 3 hektare no sosa mákina dulas kafé wet mill.', 'disbursed', 'lancar', 1, 1, 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `loan_collaterals`
--

CREATE TABLE `loan_collaterals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loan_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('sertifikadu_rai','bpkb_veikulu','konsignasaun_salariu','avalista') NOT NULL,
  `owner_name` varchar(255) NOT NULL,
  `estimated_value` decimal(15,2) NOT NULL DEFAULT 0.00,
  `description` text DEFAULT NULL,
  `document_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `loan_collaterals`
--

INSERT INTO `loan_collaterals` (`id`, `loan_id`, `type`, `owner_name`, `estimated_value`, `description`, `document_path`, `created_at`, `updated_at`) VALUES
(1, 1, 'bpkb_veikulu', 'Abilio Guterres Freitas', 1500.00, 'Motor Honda Beat tinan 2022, chapa matricula D-1234-A', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(2, 2, 'sertifikadu_rai', 'Domingos Ximenes Belo', 6000.00, 'Deklarasaun rai hela-fatin iha Bahuk Baucau luan 400m2', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(3, 3, 'sertifikadu_rai', 'Cancio Martins Barreto', 20000.00, 'Sertifikadu rai to\'os kafé iha Dukurai Letefoho luan 30,000m2', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `loan_installments`
--

CREATE TABLE `loan_installments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loan_id` bigint(20) UNSIGNED NOT NULL,
  `installment_number` int(10) UNSIGNED NOT NULL,
  `due_date` date NOT NULL,
  `principal_due` decimal(15,2) NOT NULL,
  `interest_due` decimal(15,2) NOT NULL,
  `total_due` decimal(15,2) NOT NULL,
  `penalty_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `paid_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `paid_date` datetime DEFAULT NULL,
  `status` enum('unpaid','partial','paid','overdue') NOT NULL DEFAULT 'unpaid',
  `received_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `loan_installments`
--

INSERT INTO `loan_installments` (`id`, `loan_id`, `installment_number`, `due_date`, `principal_due`, `interest_due`, `total_due`, `penalty_amount`, `paid_amount`, `paid_date`, `status`, `received_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-12-20', 166.67, 15.00, 181.67, 0.00, 181.67, '2026-11-20 07:13:32', 'paid', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(2, 1, 2, '2027-01-20', 166.67, 15.00, 181.67, 0.00, 181.67, '2026-11-20 07:13:32', 'paid', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(3, 1, 3, '2027-02-20', 166.67, 15.00, 181.67, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(4, 1, 4, '2027-03-20', 166.67, 15.00, 181.67, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(5, 1, 5, '2027-04-20', 166.67, 15.00, 181.67, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(6, 1, 6, '2027-05-20', 166.65, 15.00, 181.65, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(7, 2, 1, '2026-12-20', 291.67, 43.75, 335.42, 0.00, 335.42, '2026-11-20 07:13:32', 'paid', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(8, 2, 2, '2027-01-20', 291.67, 40.10, 331.77, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(9, 2, 3, '2027-02-20', 291.67, 36.46, 328.13, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(10, 2, 4, '2027-03-20', 291.67, 32.81, 324.48, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(11, 2, 5, '2027-04-20', 291.67, 29.17, 320.84, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(12, 2, 6, '2027-05-20', 291.67, 25.52, 317.19, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(13, 2, 7, '2027-06-20', 291.67, 21.87, 313.54, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(14, 2, 8, '2027-07-20', 291.67, 18.23, 309.90, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(15, 2, 9, '2027-08-20', 291.67, 14.58, 306.25, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(16, 2, 10, '2027-09-20', 291.67, 10.94, 302.61, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(17, 2, 11, '2027-10-20', 291.67, 7.29, 298.96, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(18, 2, 12, '2027-11-20', 291.63, 3.65, 295.28, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(19, 3, 1, '2026-12-20', 370.73, 100.00, 470.73, 0.00, 470.73, '2026-11-20 07:13:32', 'paid', 1, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(20, 3, 2, '2027-01-20', 374.44, 96.29, 470.73, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(21, 3, 3, '2027-02-20', 378.18, 92.55, 470.73, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(22, 3, 4, '2027-03-20', 381.96, 88.77, 470.73, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(23, 3, 5, '2027-04-20', 385.78, 84.95, 470.73, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(24, 3, 6, '2027-05-20', 389.64, 81.09, 470.73, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(25, 3, 7, '2027-06-20', 393.54, 77.19, 470.73, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(26, 3, 8, '2027-07-20', 397.47, 73.26, 470.73, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(27, 3, 9, '2027-08-20', 401.45, 69.28, 470.73, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(28, 3, 10, '2027-09-20', 405.46, 65.27, 470.73, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(29, 3, 11, '2027-10-20', 409.52, 61.21, 470.73, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(30, 3, 12, '2027-11-20', 413.61, 57.12, 470.73, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(31, 3, 13, '2027-12-20', 417.75, 52.98, 470.73, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(32, 3, 14, '2028-01-20', 421.93, 48.80, 470.73, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(33, 3, 15, '2028-02-20', 426.14, 44.59, 470.73, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(34, 3, 16, '2028-03-20', 430.41, 40.32, 470.73, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(35, 3, 17, '2028-04-20', 434.71, 36.02, 470.73, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(36, 3, 18, '2028-05-20', 439.06, 31.67, 470.73, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(37, 3, 19, '2028-06-20', 443.45, 27.28, 470.73, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(38, 3, 20, '2028-07-20', 447.88, 22.85, 470.73, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(39, 3, 21, '2028-08-20', 452.36, 18.37, 470.73, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(40, 3, 22, '2028-09-20', 456.88, 13.85, 470.73, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(41, 3, 23, '2028-10-20', 461.45, 9.28, 470.73, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(42, 3, 24, '2028-11-20', 466.20, 4.66, 470.86, 0.00, 0.00, NULL, 'unpaid', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `loan_products`
--

CREATE TABLE `loan_products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `min_amount` decimal(15,2) NOT NULL,
  `max_amount` decimal(15,2) NOT NULL,
  `min_tenor_months` int(10) UNSIGNED NOT NULL,
  `max_tenor_months` int(10) UNSIGNED NOT NULL,
  `interest_rate_monthly` decimal(5,2) NOT NULL,
  `interest_method` enum('flat','effective','annuity') NOT NULL,
  `admin_fee_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `late_penalty_daily_percent` decimal(5,4) NOT NULL DEFAULT 0.0010,
  `coa_receivable_id` bigint(20) UNSIGNED NOT NULL,
  `coa_interest_income_id` bigint(20) UNSIGNED NOT NULL,
  `coa_penalty_income_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `loan_products`
--

INSERT INTO `loan_products` (`id`, `code`, `name`, `min_amount`, `max_amount`, `min_tenor_months`, `max_tenor_months`, `interest_rate_monthly`, `interest_method`, `admin_fee_percent`, `late_penalty_daily_percent`, `coa_receivable_id`, `coa_interest_income_id`, `coa_penalty_income_id`, `created_at`, `updated_at`) VALUES
(1, 'LP-MICRO', 'Mikro Kréditu Negósiu (Flat Rate)', 100.00, 2000.00, 3, 12, 1.50, 'flat', 1.00, 0.1000, 3, 12, 14, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(2, 'LP-SME', 'Kréditu Negósiu Peqenu & Mediu (Effective / Sliding)', 2001.00, 10000.00, 6, 36, 1.25, 'effective', 1.50, 0.1000, 3, 12, 14, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(3, 'LP-INVEST', 'Kréditu Investimentu & Kafé Ermera (Annuity)', 5000.00, 25000.00, 12, 60, 1.00, 'annuity', 2.00, 0.0800, 3, 12, 14, '2026-11-19 22:13:32', '2026-11-19 22:13:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `members`
--

CREATE TABLE `members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cif_number` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `id_card_type` enum('BI','Kartaun Eleitorál','Pasaporte') NOT NULL,
  `id_card_number` varchar(255) NOT NULL,
  `gender` enum('M','F') NOT NULL,
  `birth_date` date NOT NULL,
  `phone` varchar(255) NOT NULL,
  `occupation` varchar(255) NOT NULL,
  `monthly_income` decimal(15,2) NOT NULL DEFAULT 0.00,
  `municipality` varchar(255) NOT NULL,
  `administrative_post` varchar(255) NOT NULL,
  `suco` varchar(255) NOT NULL,
  `aldeia` varchar(255) NOT NULL,
  `address_detail` text NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `id_document_path` varchar(255) DEFAULT NULL,
  `qr_token` char(36) NOT NULL,
  `status` enum('pending','active','inactive','resigned') NOT NULL DEFAULT 'pending',
  `joined_at` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `members`
--

INSERT INTO `members` (`id`, `branch_id`, `user_id`, `cif_number`, `full_name`, `id_card_type`, `id_card_number`, `gender`, `birth_date`, `phone`, `occupation`, `monthly_income`, `municipality`, `administrative_post`, `suco`, `aldeia`, `address_detail`, `photo_path`, `id_document_path`, `qr_token`, `status`, `joined_at`, `created_at`, `updated_at`) VALUES
(1, 1, 6, 'DIL01-2026-00001', 'Abilio Guterres Freitas', 'BI', 'TL-BI-2015-08912', 'M', '1985-04-12', '+670 77110006', 'Emprezáriu Kios & Mini Mercado', 1250.00, 'Dili', 'Dom Aleixo', 'Comoro', '30 de Agosto', 'Bairro Pité, Dili', NULL, NULL, '0e2bc89e-cfa6-44e9-98ac-3d86d77b0d90', 'active', '2025-09-20', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(2, 1, NULL, 'DIL01-2026-00002', 'Filomena da Silva Soares', 'Kartaun Eleitorál', 'TL-EL-2017-09451', 'F', '1990-08-23', '+670 77258901', 'Funsionária Públiku', 680.00, 'Dili', 'Vera Cruz', 'Colmera', 'Rumbia', 'Rua Formosa No. 12', NULL, NULL, '07225792-bb67-4510-b61b-bfb720e82778', 'active', '2025-11-20', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(3, 1, NULL, 'DIL01-2026-00003', 'Zeferino dos Reis Tilman', 'BI', 'TL-BI-2012-04512', 'M', '1982-11-05', '+670 77341290', 'Mekaniku & Oficina', 950.00, 'Dili', 'Cristo Rei', 'Becora', 'Mota Ulun', 'Estrada Becora, Dili', NULL, NULL, 'b82f83c5-dde0-4b4c-9458-68fbe27ef203', 'active', '2026-01-20', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(4, 1, NULL, 'DIL01-2026-00004', 'Esperança de Carvalho', 'Kartaun Eleitorál', 'TL-EL-2020-03299', 'F', '1995-02-17', '+670 77489213', 'Professora Ensinu Báziku', 450.00, 'Dili', 'Nain Feto', 'Santa Cruz', 'Audian', 'Audian, Dili', NULL, NULL, 'f0429d59-2815-48f6-af04-2ba8fba7b74b', 'pending', NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(5, 2, NULL, 'BAU01-2026-00001', 'Domingos Ximenes Belo', 'BI', 'TL-BI-2016-07821', 'M', '1987-07-19', '+670 77561234', 'Peskatór & Negosiante Na\'an', 800.00, 'Baucau', 'Baucau', 'Bahuk', 'Otelari', 'Baucau Vila Nova', NULL, NULL, '8669cc1c-5e1f-4b32-8323-f1271d6d44b3', 'active', '2026-03-20', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(6, 2, NULL, 'BAU01-2026-00002', 'Jacinta da Costa Amaral', 'Kartaun Eleitorál', 'TL-EL-2018-09182', 'F', '1992-09-30', '+670 77672345', 'Negosiante Fini & Produtu Hortikultura', 620.00, 'Baucau', 'Venilale', 'Uatu Haco', 'Lia Bala', 'Venilale Centro', NULL, NULL, 'a2a4b639-9349-407a-a8cf-f3eeddbb53e4', 'active', '2026-04-20', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(7, 2, NULL, 'BAU01-2026-00003', 'Bernardo Freitas da Silva', 'Pasaporte', 'TL-P-2021-00281', 'M', '1980-03-14', '+670 77783456', 'Kontratista Lokál', 2100.00, 'Baucau', 'Vemasse', 'Ostico', 'Caicua', 'Estrada Nasionál Vemasse', NULL, NULL, 'c811a443-7605-4f2d-8ad7-0c4d66e6b4f5', 'active', '2026-05-20', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(8, 3, NULL, 'ERM01-2026-00001', 'Cancio Martins Barreto', 'BI', 'TL-BI-2014-06124', 'M', '1979-12-08', '+670 77894567', 'Agrikultór Kafé Orgániku', 1800.00, 'Ermera', 'Letefoho', 'Dukurai', 'Lacau', 'Aldeia Lacau, Letefoho', NULL, NULL, '8c02722f-76bb-40b3-bebf-86252f787240', 'active', '2025-12-20', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(9, 3, NULL, 'ERM01-2026-00002', 'Lurdes de Jesus Salsinha', 'Kartaun Eleitorál', 'TL-EL-2019-01298', 'F', '1991-06-25', '+670 77905678', 'Dona de Kios & Negósiu Pulsa', 550.00, 'Ermera', 'Ermera', 'Poetete', 'Gleno Vila', 'Merkadu Gleno, Ermera', NULL, NULL, '0957e220-3a02-432b-9b38-3340b39def4f', 'active', '2026-02-20', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(10, 3, NULL, 'ERM01-2026-00003', 'Tomas Pinto de Araujo', 'BI', 'TL-BI-2018-09765', 'M', '1984-10-11', '+670 77016789', 'Kondutór Angkuta Gleno-Dili', 700.00, 'Ermera', 'Hatolia', 'Aculau', 'Tocoluli', 'Hatolia Vila', NULL, NULL, '5328887d-1672-48d3-96bf-deeab0f7fd47', 'active', '2026-06-20', '2026-11-19 22:13:32', '2026-11-19 22:13:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `member_savings`
--

CREATE TABLE `member_savings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `saving_type_id` bigint(20) UNSIGNED NOT NULL,
  `account_number` varchar(255) NOT NULL,
  `balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `maturity_date` date DEFAULT NULL,
  `status` enum('active','closed') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `member_savings`
--

INSERT INTO `member_savings` (`id`, `branch_id`, `member_id`, `saving_type_id`, `account_number`, `balance`, `maturity_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, '100100001', 100.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(2, 1, 1, 2, '200100001', 50.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(3, 1, 1, 3, '300100001', 3997.74, NULL, 'active', '2026-11-19 22:13:32', '2026-11-22 17:31:22'),
(4, 1, 2, 1, '100100002', 50.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(5, 1, 2, 2, '200100002', 20.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(6, 1, 2, 3, '300100002', 742.66, NULL, 'active', '2026-11-19 22:13:32', '2026-11-22 17:31:22'),
(7, 1, 3, 1, '100100003', 50.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(8, 1, 3, 2, '200100003', 20.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(9, 1, 3, 3, '300100003', 482.61, NULL, 'active', '2026-11-19 22:13:32', '2026-11-22 17:31:22'),
(10, 2, 5, 1, '100200001', 100.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(11, 2, 5, 2, '200200001', 0.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(12, 2, 5, 3, '300200001', 400.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(13, 2, 6, 1, '100200002', 50.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(14, 2, 6, 2, '200200002', 20.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(15, 2, 6, 3, '300200002', 169.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(16, 2, 7, 1, '100200003', 50.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(17, 2, 7, 2, '200200003', 20.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(18, 2, 7, 3, '300200003', 58.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(19, 3, 8, 1, '100300001', 150.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(20, 3, 8, 2, '200300001', 0.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(21, 3, 8, 3, '300300001', 1200.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(22, 3, 9, 1, '100300002', 50.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(23, 3, 9, 2, '200300002', 20.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(24, 3, 9, 3, '300300002', 142.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(25, 3, 10, 1, '100300003', 50.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(26, 3, 10, 2, '200300003', 20.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(27, 3, 10, 3, '300300003', 213.00, NULL, 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(28, 3, 8, 4, '400300001', 2000.00, '2027-11-20', 'active', '2026-11-19 22:13:32', '2026-11-19 22:13:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_20_053258_create_permission_tables', 1),
(5, '2026_11_20_053259_create_activity_log_table', 1),
(6, '2026_11_20_060001_create_chart_of_accounts_table', 1),
(7, '2026_11_20_060002_create_saving_types_table', 1),
(8, '2026_11_20_060003_create_loan_products_table', 1),
(9, '2026_11_20_060004_create_members_table', 1),
(10, '2026_11_20_060005_create_member_savings_table', 1),
(11, '2026_11_20_060006_create_saving_transactions_table', 1),
(12, '2026_11_20_060007_create_loans_table', 1),
(13, '2026_11_20_060008_create_loan_collaterals_table', 1),
(14, '2026_11_20_060009_create_loan_installments_table', 1),
(15, '2026_11_20_060010_create_journals_and_journal_details_tables', 1),
(16, '2026_11_20_060011_create_shu_distributions_and_allocations_tables', 1),
(17, '2026_11_20_060012_create_cms_contents_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(3, 'App\\Models\\User', 3),
(4, 'App\\Models\\User', 4),
(5, 'App\\Models\\User', 5),
(6, 'App\\Models\\User', 6);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'view branches', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(2, 'create branches', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(3, 'edit branches', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(4, 'view members', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(5, 'create members', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(6, 'edit members', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(7, 'approve members', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(8, 'view savings', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(9, 'deposit savings', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(10, 'withdraw savings', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(11, 'open term deposit', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(12, 'view loans', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(13, 'create loans', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(14, 'survey loans', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(15, 'approve loans', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(16, 'reject loans', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(17, 'disburse loans', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(18, 'receive loan payments', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(19, 'view accounting', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(20, 'create journal', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(21, 'view reports', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(22, 'distribute shu', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(23, 'manage users', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(24, 'manage roles', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(25, 'switch branch', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'super_admin', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(2, 'branch_manager', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(3, 'teller', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(4, 'loan_officer', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(5, 'auditor', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30'),
(6, 'member', 'web', '2026-11-19 22:13:30', '2026-11-19 22:13:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 2),
(1, 5),
(4, 2),
(4, 3),
(4, 4),
(4, 5),
(5, 2),
(5, 3),
(5, 4),
(6, 2),
(7, 2),
(8, 2),
(8, 3),
(8, 5),
(8, 6),
(9, 2),
(9, 3),
(10, 2),
(10, 3),
(11, 2),
(12, 2),
(12, 3),
(12, 4),
(12, 5),
(12, 6),
(13, 2),
(13, 4),
(13, 6),
(14, 2),
(14, 4),
(15, 2),
(16, 2),
(17, 2),
(18, 2),
(18, 3),
(19, 2),
(19, 5),
(20, 2),
(21, 2),
(21, 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `saving_transactions`
--

CREATE TABLE `saving_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `member_saving_id` bigint(20) UNSIGNED NOT NULL,
  `transaction_code` varchar(255) NOT NULL,
  `type` enum('deposit','withdrawal','transfer_in','transfer_out','interest') NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `balance_before` decimal(15,2) NOT NULL,
  `balance_after` decimal(15,2) NOT NULL,
  `reference_note` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `transaction_date` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `saving_transactions`
--

INSERT INTO `saving_transactions` (`id`, `branch_id`, `member_saving_id`, `transaction_code`, `type`, `amount`, `balance_before`, `balance_after`, `reference_note`, `created_by`, `transaction_date`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'TRX-DEP-DIL01-20261120071332-919', 'deposit', 100.00, 0.00, 100.00, 'Depózitu Inisiál Pokok', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(2, 1, 2, 'TRX-DEP-DIL01-20261120071332-173', 'deposit', 50.00, 0.00, 50.00, 'Depózitu Wajib Fulan-Fulan', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(3, 1, 3, 'TRX-DEP-DIL01-20261120071332-516', 'deposit', 500.00, 0.00, 500.00, 'Depózitu Poupança Voluntária', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(4, 1, 3, 'TRX-DEP-DIL01-20261120071332-910', 'deposit', 250.00, 500.00, 750.00, 'Adisionál Poupança Sukarela', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(5, 2, 10, 'TRX-DEP-BAU01-20261120071332-534', 'deposit', 100.00, 0.00, 100.00, 'Depózitu Pokok', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(6, 2, 12, 'TRX-DEP-BAU01-20261120071332-583', 'deposit', 400.00, 0.00, 400.00, 'Depózitu Sukarela Peskatór', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(7, 3, 19, 'TRX-DEP-ERM01-20261120071332-700', 'deposit', 150.00, 0.00, 150.00, 'Depózitu Pokok Ermera', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(8, 3, 21, 'TRX-DEP-ERM01-20261120071332-468', 'deposit', 1200.00, 0.00, 1200.00, 'Depózitu Lukru Koileta Kafé', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(9, 3, 28, 'TRX-DEP-ERM01-20261120071332-479', 'deposit', 2000.00, 0.00, 2000.00, 'Depózitu Inisiál Berjangka', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(10, 1, 4, 'TRX-DEP-DIL01-20261120071332-939', 'deposit', 50.00, 0.00, 50.00, 'Depózitu Inisiál Pokok', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(11, 1, 5, 'TRX-DEP-DIL01-20261120071332-505', 'deposit', 20.00, 0.00, 20.00, 'Depózitu Obrigatória Wajib', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(12, 1, 6, 'TRX-DEP-DIL01-20261120071332-506', 'deposit', 280.00, 0.00, 280.00, 'Depózitu Sukarela', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(13, 1, 7, 'TRX-DEP-DIL01-20261120071332-862', 'deposit', 50.00, 0.00, 50.00, 'Depózitu Inisiál Pokok', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(14, 1, 8, 'TRX-DEP-DIL01-20261120071332-483', 'deposit', 20.00, 0.00, 20.00, 'Depózitu Obrigatória Wajib', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(15, 1, 9, 'TRX-DEP-DIL01-20261120071332-683', 'deposit', 168.00, 0.00, 168.00, 'Depózitu Sukarela', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(16, 2, 13, 'TRX-DEP-BAU01-20261120071332-659', 'deposit', 50.00, 0.00, 50.00, 'Depózitu Inisiál Pokok', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(17, 2, 14, 'TRX-DEP-BAU01-20261120071332-370', 'deposit', 20.00, 0.00, 20.00, 'Depózitu Obrigatória Wajib', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(18, 2, 15, 'TRX-DEP-BAU01-20261120071332-630', 'deposit', 169.00, 0.00, 169.00, 'Depózitu Sukarela', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(19, 2, 16, 'TRX-DEP-BAU01-20261120071332-857', 'deposit', 50.00, 0.00, 50.00, 'Depózitu Inisiál Pokok', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(20, 2, 17, 'TRX-DEP-BAU01-20261120071332-686', 'deposit', 20.00, 0.00, 20.00, 'Depózitu Obrigatória Wajib', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(21, 2, 18, 'TRX-DEP-BAU01-20261120071332-885', 'deposit', 58.00, 0.00, 58.00, 'Depózitu Sukarela', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(22, 3, 22, 'TRX-DEP-ERM01-20261120071332-967', 'deposit', 50.00, 0.00, 50.00, 'Depózitu Inisiál Pokok', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(23, 3, 23, 'TRX-DEP-ERM01-20261120071332-846', 'deposit', 20.00, 0.00, 20.00, 'Depózitu Obrigatória Wajib', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(24, 3, 24, 'TRX-DEP-ERM01-20261120071332-244', 'deposit', 142.00, 0.00, 142.00, 'Depózitu Sukarela', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(25, 3, 25, 'TRX-DEP-ERM01-20261120071332-478', 'deposit', 50.00, 0.00, 50.00, 'Depózitu Inisiál Pokok', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(26, 3, 26, 'TRX-DEP-ERM01-20261120071332-172', 'deposit', 20.00, 0.00, 20.00, 'Depózitu Obrigatória Wajib', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(27, 3, 27, 'TRX-DEP-ERM01-20261120071332-630', 'deposit', 213.00, 0.00, 213.00, 'Depózitu Sukarela', 1, '2026-11-20 07:13:32', '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(28, 1, 3, 'TRX-DEP-DIL01-20261120071341-293', 'deposit', 50.00, 750.00, 800.00, 'Test Deposit from Automated Test', 3, '2026-11-20 07:13:41', '2026-11-19 22:13:41', '2026-11-19 22:13:41'),
(29, 1, 3, 'TRX-WTH-DIL01-20261120071341-912', 'withdrawal', 25.00, 800.00, 775.00, 'Test Withdrawal from Automated Test', 3, '2026-11-20 07:13:41', '2026-11-19 22:13:41', '2026-11-19 22:13:41'),
(30, 1, 3, 'TRX-DEP-DIL01-20261123023122-829', 'deposit', 3222.74, 775.00, 3997.74, 'Distribuisaun SHU Tinan Fiskál 2026', 1, '2026-11-23 02:31:22', '2026-11-22 17:31:22', '2026-11-22 17:31:22'),
(31, 1, 6, 'TRX-DEP-DIL01-20261123023122-377', 'deposit', 462.66, 280.00, 742.66, 'Distribuisaun SHU Tinan Fiskál 2026', 1, '2026-11-23 02:31:22', '2026-11-22 17:31:22', '2026-11-22 17:31:22'),
(32, 1, 9, 'TRX-DEP-DIL01-20261123023122-496', 'deposit', 314.61, 168.00, 482.61, 'Distribuisaun SHU Tinan Fiskál 2026', 1, '2026-11-23 02:31:22', '2026-11-22 17:31:22', '2026-11-22 17:31:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `saving_types`
--

CREATE TABLE `saving_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` enum('POKOK','WAJIB','SUKARELA','BERJANGKA') NOT NULL,
  `name` varchar(255) NOT NULL,
  `min_deposit` decimal(15,2) NOT NULL DEFAULT 0.00,
  `annual_interest_rate` decimal(5,2) NOT NULL DEFAULT 0.00,
  `is_withdrawable` tinyint(1) NOT NULL DEFAULT 1,
  `coa_account_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `saving_types`
--

INSERT INTO `saving_types` (`id`, `code`, `name`, `min_deposit`, `annual_interest_rate`, `is_withdrawable`, `coa_account_id`, `created_at`, `updated_at`) VALUES
(1, 'POKOK', 'Poupança Prinsipál (Simpanan Pokok)', 50.00, 0.00, 0, 5, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(2, 'WAJIB', 'Poupança Obrigatória (Simpanan Wajib)', 10.00, 0.00, 0, 6, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(3, 'SUKARELA', 'Poupança Voluntária (Simpanan Sukarela)', 5.00, 2.50, 1, 7, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(4, 'BERJANGKA', 'Depózitu a Prazu (Simpanan Berjangka / Term)', 500.00, 6.00, 0, 8, '2026-11-19 22:13:32', '2026-11-19 22:13:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('7ShoSFvdnievyemy8BfGUn3MMrxrTM2uPzYJqJk5', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'eyJfdG9rZW4iOiJheWhMUlpreTZleFJncWZON0dBd0ZZZ1VWdDNTT3d2TVNTeWdYejlYIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0XC9rb3BlcmF0aXZhXC9wdWJsaWMiLCJyb3V0ZSI6ImhvbWUifX0=', 1795401426);

-- --------------------------------------------------------

--
-- Struktur dari tabel `shu_distributions`
--

CREATE TABLE `shu_distributions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fiscal_year` smallint(5) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `total_net_profit` decimal(15,2) NOT NULL,
  `member_saving_pool_percent` decimal(5,2) NOT NULL,
  `member_loan_pool_percent` decimal(5,2) NOT NULL,
  `reserve_fund_percent` decimal(5,2) NOT NULL,
  `status` enum('draft','distributed') NOT NULL DEFAULT 'draft',
  `distributed_at` datetime DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `shu_distributions`
--

INSERT INTO `shu_distributions` (`id`, `fiscal_year`, `branch_id`, `total_net_profit`, `member_saving_pool_percent`, `member_loan_pool_percent`, `reserve_fund_percent`, `status`, `distributed_at`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 2026, 1, 5000.00, 40.00, 40.00, 20.00, 'distributed', '2026-11-23 02:31:22', 1, '2026-11-22 17:31:11', '2026-11-22 17:31:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `shu_member_allocations`
--

CREATE TABLE `shu_member_allocations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `shu_distribution_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `saving_average_balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `saving_shu_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `loan_interest_paid` decimal(15,2) NOT NULL DEFAULT 0.00,
  `loan_shu_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_shu` decimal(15,2) NOT NULL DEFAULT 0.00,
  `is_paid` tinyint(1) NOT NULL DEFAULT 0,
  `paid_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `shu_member_allocations`
--

INSERT INTO `shu_member_allocations` (`id`, `shu_distribution_id`, `member_id`, `saving_average_balance`, `saving_shu_amount`, `loan_interest_paid`, `loan_shu_amount`, `total_shu`, `is_paid`, `paid_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 925.00, 1222.74, 30.00, 2000.00, 3222.74, 1, '2026-11-23 02:31:22', '2026-11-22 17:31:11', '2026-11-22 17:31:22'),
(2, 1, 2, 350.00, 462.66, 0.00, 0.00, 462.66, 1, '2026-11-23 02:31:22', '2026-11-22 17:31:11', '2026-11-22 17:31:22'),
(3, 1, 3, 238.00, 314.61, 0.00, 0.00, 314.61, 1, '2026-11-23 02:31:22', '2026-11-22 17:31:11', '2026-11-22 17:31:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `branch_id`, `name`, `email`, `phone`, `email_verified_at`, `password`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Super Administrator KSP', 'superadmin@koperativa.tl', '+670 77110001', NULL, '$2y$12$CYftO0wVITAPM4peBf3uee9gxN6dpU0J3sZyQ5dDvpRsXtAPM6kju', 1, NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(2, 1, 'Mario da Costa (Gerente Dili)', 'manager.dili@koperativa.tl', '+670 77110002', NULL, '$2y$12$/9VK1Dg23kINib5HbNrHLuSqHGVO2phtnmLB0EFVbzPUdnKayJqte', 1, NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(3, 1, 'Beatriz Amaral (Teller Dili)', 'teller.dili@koperativa.tl', '+670 77110003', NULL, '$2y$12$dbLfAx1/oFvYWPNAkjBkE.4f7wB4eK7E3sY/MXHmlix.wSuBEx/vy', 1, NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(4, 1, 'Filomeno Pinto (Loan Officer Dili)', 'loanofficer.dili@koperativa.tl', '+670 77110004', NULL, '$2y$12$q8tX1ns7up.sk2NZbCFpSOg4TT77NKNcNtd5Iu45PMSemSlMTmHPq', 1, NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(5, NULL, 'Dr. Joao Baptista (Auditor Internu)', 'auditor@koperativa.tl', '+670 77110005', NULL, '$2y$12$yrNo4PTDBl3weKU1C6z/GOhzrN6YgQWwl4iPUda7x.SuEvRnUV9uC', 1, NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32'),
(6, 1, 'Abilio Guterres (Membru Ezemplu)', 'member1@koperativa.tl', '+670 77110006', NULL, '$2y$12$qXw8UO/dVL1/N3W8GjqZ8eCZsMDlkgCdnZHUj7hQKOdtaV7RXT/mu', 1, NULL, '2026-11-19 22:13:32', '2026-11-19 22:13:32');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subject` (`subject_type`,`subject_id`),
  ADD KEY `causer` (`causer_type`,`causer_id`),
  ADD KEY `activity_log_log_name_index` (`log_name`);

--
-- Indeks untuk tabel `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `branches_code_unique` (`code`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `chart_of_accounts`
--
ALTER TABLE `chart_of_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `chart_of_accounts_code_unique` (`code`);

--
-- Indeks untuk tabel `cms_contents`
--
ALTER TABLE `cms_contents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cms_contents_slug_unique` (`slug`),
  ADD KEY `cms_contents_section_is_published_index` (`section`,`is_published`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `journals`
--
ALTER TABLE `journals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `journals_journal_number_unique` (`journal_number`),
  ADD KEY `journals_created_by_foreign` (`created_by`),
  ADD KEY `journals_branch_id_journal_date_index` (`branch_id`,`journal_date`),
  ADD KEY `journals_reference_type_reference_id_index` (`reference_type`,`reference_id`);

--
-- Indeks untuk tabel `journal_details`
--
ALTER TABLE `journal_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `journal_details_journal_id_index` (`journal_id`),
  ADD KEY `journal_details_coa_id_index` (`coa_id`);

--
-- Indeks untuk tabel `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `loans_loan_number_unique` (`loan_number`),
  ADD KEY `loans_loan_product_id_foreign` (`loan_product_id`),
  ADD KEY `loans_surveyed_by_foreign` (`surveyed_by`),
  ADD KEY `loans_approved_by_foreign` (`approved_by`),
  ADD KEY `loans_disbursed_by_foreign` (`disbursed_by`),
  ADD KEY `loans_branch_id_status_index` (`branch_id`,`status`),
  ADD KEY `loans_branch_id_collectibility_index` (`branch_id`,`collectibility`),
  ADD KEY `loans_member_id_status_index` (`member_id`,`status`);

--
-- Indeks untuk tabel `loan_collaterals`
--
ALTER TABLE `loan_collaterals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loan_collaterals_loan_id_foreign` (`loan_id`);

--
-- Indeks untuk tabel `loan_installments`
--
ALTER TABLE `loan_installments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loan_installments_received_by_foreign` (`received_by`),
  ADD KEY `loan_installments_loan_id_installment_number_index` (`loan_id`,`installment_number`),
  ADD KEY `loan_installments_due_date_status_index` (`due_date`,`status`);

--
-- Indeks untuk tabel `loan_products`
--
ALTER TABLE `loan_products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `loan_products_code_unique` (`code`),
  ADD KEY `loan_products_coa_receivable_id_foreign` (`coa_receivable_id`),
  ADD KEY `loan_products_coa_interest_income_id_foreign` (`coa_interest_income_id`),
  ADD KEY `loan_products_coa_penalty_income_id_foreign` (`coa_penalty_income_id`);

--
-- Indeks untuk tabel `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `members_cif_number_unique` (`cif_number`),
  ADD UNIQUE KEY `members_id_card_number_unique` (`id_card_number`),
  ADD UNIQUE KEY `members_qr_token_unique` (`qr_token`),
  ADD KEY `members_user_id_foreign` (`user_id`),
  ADD KEY `members_branch_id_status_index` (`branch_id`,`status`),
  ADD KEY `members_cif_number_index` (`cif_number`),
  ADD KEY `members_id_card_number_index` (`id_card_number`);

--
-- Indeks untuk tabel `member_savings`
--
ALTER TABLE `member_savings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `member_savings_account_number_unique` (`account_number`),
  ADD KEY `member_savings_saving_type_id_foreign` (`saving_type_id`),
  ADD KEY `member_savings_branch_id_status_index` (`branch_id`,`status`),
  ADD KEY `member_savings_member_id_saving_type_id_index` (`member_id`,`saving_type_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indeks untuk tabel `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indeks untuk tabel `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indeks untuk tabel `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indeks untuk tabel `saving_transactions`
--
ALTER TABLE `saving_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `saving_transactions_transaction_code_unique` (`transaction_code`),
  ADD KEY `saving_transactions_created_by_foreign` (`created_by`),
  ADD KEY `saving_transactions_branch_id_transaction_date_index` (`branch_id`,`transaction_date`),
  ADD KEY `saving_transactions_member_saving_id_transaction_date_index` (`member_saving_id`,`transaction_date`);

--
-- Indeks untuk tabel `saving_types`
--
ALTER TABLE `saving_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `saving_types_code_unique` (`code`),
  ADD KEY `saving_types_coa_account_id_foreign` (`coa_account_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `shu_distributions`
--
ALTER TABLE `shu_distributions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shu_distributions_branch_id_foreign` (`branch_id`),
  ADD KEY `shu_distributions_created_by_foreign` (`created_by`),
  ADD KEY `shu_distributions_fiscal_year_branch_id_index` (`fiscal_year`,`branch_id`);

--
-- Indeks untuk tabel `shu_member_allocations`
--
ALTER TABLE `shu_member_allocations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shu_member_allocations_member_id_foreign` (`member_id`),
  ADD KEY `shu_member_allocations_shu_distribution_id_member_id_index` (`shu_distribution_id`,`member_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_branch_id_foreign` (`branch_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `branches`
--
ALTER TABLE `branches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `chart_of_accounts`
--
ALTER TABLE `chart_of_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `cms_contents`
--
ALTER TABLE `cms_contents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `journals`
--
ALTER TABLE `journals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT untuk tabel `journal_details`
--
ALTER TABLE `journal_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT untuk tabel `loans`
--
ALTER TABLE `loans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `loan_collaterals`
--
ALTER TABLE `loan_collaterals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `loan_installments`
--
ALTER TABLE `loan_installments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT untuk tabel `loan_products`
--
ALTER TABLE `loan_products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `members`
--
ALTER TABLE `members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `member_savings`
--
ALTER TABLE `member_savings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `saving_transactions`
--
ALTER TABLE `saving_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT untuk tabel `saving_types`
--
ALTER TABLE `saving_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `shu_distributions`
--
ALTER TABLE `shu_distributions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `shu_member_allocations`
--
ALTER TABLE `shu_member_allocations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `journals`
--
ALTER TABLE `journals`
  ADD CONSTRAINT `journals_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`),
  ADD CONSTRAINT `journals_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `journal_details`
--
ALTER TABLE `journal_details`
  ADD CONSTRAINT `journal_details_coa_id_foreign` FOREIGN KEY (`coa_id`) REFERENCES `chart_of_accounts` (`id`),
  ADD CONSTRAINT `journal_details_journal_id_foreign` FOREIGN KEY (`journal_id`) REFERENCES `journals` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `loans_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `loans_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`),
  ADD CONSTRAINT `loans_disbursed_by_foreign` FOREIGN KEY (`disbursed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `loans_loan_product_id_foreign` FOREIGN KEY (`loan_product_id`) REFERENCES `loan_products` (`id`),
  ADD CONSTRAINT `loans_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`),
  ADD CONSTRAINT `loans_surveyed_by_foreign` FOREIGN KEY (`surveyed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `loan_collaterals`
--
ALTER TABLE `loan_collaterals`
  ADD CONSTRAINT `loan_collaterals_loan_id_foreign` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `loan_installments`
--
ALTER TABLE `loan_installments`
  ADD CONSTRAINT `loan_installments_loan_id_foreign` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`id`),
  ADD CONSTRAINT `loan_installments_received_by_foreign` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `loan_products`
--
ALTER TABLE `loan_products`
  ADD CONSTRAINT `loan_products_coa_interest_income_id_foreign` FOREIGN KEY (`coa_interest_income_id`) REFERENCES `chart_of_accounts` (`id`),
  ADD CONSTRAINT `loan_products_coa_penalty_income_id_foreign` FOREIGN KEY (`coa_penalty_income_id`) REFERENCES `chart_of_accounts` (`id`),
  ADD CONSTRAINT `loan_products_coa_receivable_id_foreign` FOREIGN KEY (`coa_receivable_id`) REFERENCES `chart_of_accounts` (`id`);

--
-- Ketidakleluasaan untuk tabel `members`
--
ALTER TABLE `members`
  ADD CONSTRAINT `members_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`),
  ADD CONSTRAINT `members_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `member_savings`
--
ALTER TABLE `member_savings`
  ADD CONSTRAINT `member_savings_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`),
  ADD CONSTRAINT `member_savings_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`),
  ADD CONSTRAINT `member_savings_saving_type_id_foreign` FOREIGN KEY (`saving_type_id`) REFERENCES `saving_types` (`id`);

--
-- Ketidakleluasaan untuk tabel `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `saving_transactions`
--
ALTER TABLE `saving_transactions`
  ADD CONSTRAINT `saving_transactions_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`),
  ADD CONSTRAINT `saving_transactions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `saving_transactions_member_saving_id_foreign` FOREIGN KEY (`member_saving_id`) REFERENCES `member_savings` (`id`);

--
-- Ketidakleluasaan untuk tabel `saving_types`
--
ALTER TABLE `saving_types`
  ADD CONSTRAINT `saving_types_coa_account_id_foreign` FOREIGN KEY (`coa_account_id`) REFERENCES `chart_of_accounts` (`id`);

--
-- Ketidakleluasaan untuk tabel `shu_distributions`
--
ALTER TABLE `shu_distributions`
  ADD CONSTRAINT `shu_distributions_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`),
  ADD CONSTRAINT `shu_distributions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `shu_member_allocations`
--
ALTER TABLE `shu_member_allocations`
  ADD CONSTRAINT `shu_member_allocations_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`),
  ADD CONSTRAINT `shu_member_allocations_shu_distribution_id_foreign` FOREIGN KEY (`shu_distribution_id`) REFERENCES `shu_distributions` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
