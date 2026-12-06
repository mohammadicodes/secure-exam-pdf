# 🔒 Secure Exam PDF

A **Laravel 13** application that converts JSON exam questions into **rasterized, watermarked, copy-protected PDF files** using headless Chromium and TCPDF.

---

## 🎯 Overview

**Secure Exam PDF** is a security-focused document generation tool for educational institutions, exam centers, and assessment platforms. It ingests exam questions in JSON format, renders each page as a high-resolution PNG with Chromium, and assembles them into a final PDF with **multiple layers of copy protection** — rasterization, watermarking, owner-password encryption, and signed download URLs.

No single method is foolproof, but combined, these layers make automated extraction, copying, and redistribution impractical.

---

## 🔄 Processing Pipeline

1. **Validate** — JSON file is checked for MIME type, extension, size, and schema.
2. **Store** — File is saved to private disk storage with a random filename.
3. **Queue** — A background job prepares each page as a standalone HTML template.
4. **Render** — Browsershot + Chromium converts each page to PNG at a configurable DPI.
5. **Assemble** — TCPDF embeds the images into a PDF **without a text layer**.
6. **Protect** — PDF is encrypted with a random **owner password**; copy/modify/extract permissions are disabled.
7. **Cleanup** — Input JSON and all temporary images are deleted.
8. **Deliver** — Download is only possible via a **signed, time-limited URL**.

---

## ✨ Key Features

- **JSON Schema Validation** — Strict input validation (MIME, extension, size, schema)
- **Chromium Rasterization** — Pixel-perfect rendering via Browsershot with adjustable DPI
- **No Text Layer** — TCPDF embeds images only, preventing copy/paste extraction
- **Watermarking** — Traceable watermarks embedded in rendered pages
- **PDF Permission Lockdown** — Copy, modify, and extract permissions disabled
- **Owner Password Encryption** — Random owner password per PDF
- **Private Storage** — Input files stored privately with random filenames
- **Signed Download URLs** — Time-limited, signed URLs prevent unauthorized access
- **No Caching** — Responses are not cached
- **Rate Limiting** — Protects against abuse
- **Queue-Based Processing** — Heavy rendering offloaded to background jobs
- **Automatic Cleanup** — Input and temporary images deleted after processing

---

## 🛠️ Tech Stack

| Component | Technology |
|-----------|-----------|
| **Framework** | Laravel 13 |
| **Language** | PHP 8.3+ |
| **PDF Engine** | TCPDF (images only, no text layer) |
| **Renderer** | Browsershot + headless Chromium |
| **Storage** | Private disk (random filenames) |
| **Queue** | Laravel Queue (`--tries=3 --timeout=300`) |
| **Deployment** | Docker (Dockerfile + compose.yaml) |
| **Testing** | PHPUnit (`php artisan test`) |

---

## 📋 JSON Input Format

```json
{
  "title": "Exam Title",
  "pages": [
    {
      "questions": [
        { "text": "Question text", "options": ["Option 1", "Option 2"] }
      ]
    }
  ]
}
