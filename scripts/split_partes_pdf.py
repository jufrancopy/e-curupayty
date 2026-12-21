#!/usr/bin/env python3
"""
Splits a consolidated Sibelius/MuseScore/Finale 'Partes' PDF into individual
per-instrument PDFs and prints a JSON array of extracted parts to stdout.

Usage: python3 scripts/split_partes_pdf.py <input.pdf> <output_dir>
"""
import json
import os
import re
import sys
import unicodedata


def slugify(text: str) -> str:
    text = unicodedata.normalize("NFKD", text).encode("ascii", "ignore").decode("ascii")
    return re.sub(r"[^a-zA-Z0-9]+", "-", text.lower()).strip("-")


INSTRUMENT_PATTERN = re.compile(
    r"^(flute|flauta|viol[ií]n\s*ii|viol[ií]n\s*i|viol[ií]n|viola|violoncello|violonchelo|violon\w*|cello|"
    r"contrabass|contrabajo|contr\w*|piano|percusi[oó]n|percussion|voz|voice|soprano|tenor|alto|bajo|"
    r"(?:acoustic|classical|electric)?\s*guitar(?:ra)?)"
    r"(?:\s+(\d+))?$",
    re.IGNORECASE,
)


def normalize_instrument(raw: str) -> str:
    low = raw.lower().strip()
    if low in ("flute", "flauta"):
        return "Flauta"
    if re.match(r"^viol[ií]n\s*ii$", low):
        return "Violín II"
    if re.match(r"^viol[ií]n\s*i$", low):
        return "Violín I"
    if re.match(r"^viol[ií]n$", low):
        return "Violín"
    if low == "viola":
        return "Viola"
    if low.startswith("violon") or low == "cello":
        return "Cello"
    if low.startswith("contr"):
        return "Contrabajo"
    if low == "piano":
        return "Piano"
    if low.startswith("percusi") or low == "percussion":
        return "Percusión"
    if low in ("voz", "voice", "soprano", "tenor", "alto", "bajo"):
        return "Voz"
    if "guitar" in low:
        return "Guitarra"
    return raw.strip()


def split_with_pymupdf(input_pdf: str, output_dir: str):
    import pymupdf

    doc = pymupdf.open(input_pdf)
    parts = []
    flute_count = 0
    violin_count = 0

    for i, page in enumerate(doc):
        blocks = page.get_text("blocks")
        detected = None
        is_cont = False

        for b in sorted(blocks, key=lambda x: (round(x[1], 1), round(x[0], 1))):
            if b[0] < 160 and b[1] < 90:
                txt = " ".join(b[4].split()).strip()
                m = INSTRUMENT_PATTERN.match(txt)
                if m:
                    detected = normalize_instrument(m.group(1))
                    is_cont = m.group(2) is not None
                    break

        if detected is None:
            if parts:
                parts[-1][1].append(i)
            else:
                parts.append(("Parte 1", [i]))
        elif is_cont and parts:
            parts[-1][1].append(i)
        else:
            if detected == "Flauta":
                flute_count += 1
                label = "Flauta I" if flute_count == 1 else "Flauta II"
            elif detected == "Violín":
                violin_count += 1
                label = "Violín I" if violin_count == 1 else "Violín II"
            else:
                label = detected
            parts.append((label, [i]))

    os.makedirs(output_dir, exist_ok=True)
    result = []
    for label, page_indices in parts:
        new_doc = pymupdf.open()
        for p_idx in page_indices:
            new_doc.insert_pdf(doc, from_page=p_idx, to_page=p_idx)
        filename = f"{slugify(label)}.pdf"
        out_path = os.path.join(output_dir, filename)
        new_doc.save(out_path)
        new_doc.close()
        result.append({
            "instrumento": label,
            "slug": slugify(label),
            "filename": filename,
            "pages": len(page_indices),
        })

    doc.close()
    return result


def split_with_pypdf(input_pdf: str, output_dir: str):
    from pypdf import PdfReader, PdfWriter

    reader = PdfReader(input_pdf)
    parts = []
    flute_count = 0
    violin_count = 0

    for i, page in enumerate(reader.pages):
        text = page.extract_text() or ""
        lines = [ln.strip() for ln in text.splitlines() if ln.strip()][:8]
        detected = None
        is_cont = False

        for ln in lines:
            m = INSTRUMENT_PATTERN.match(ln)
            if m:
                detected = normalize_instrument(m.group(1))
                is_cont = m.group(2) is not None
                break

        if detected is None:
            if parts:
                parts[-1][1].append(i)
            else:
                parts.append(("Parte 1", [i]))
        elif is_cont and parts:
            parts[-1][1].append(i)
        else:
            if detected == "Flauta":
                flute_count += 1
                label = "Flauta I" if flute_count == 1 else "Flauta II"
            elif detected == "Violín":
                violin_count += 1
                label = "Violín I" if violin_count == 1 else "Violín II"
            else:
                label = detected
            parts.append((label, [i]))

    os.makedirs(output_dir, exist_ok=True)
    result = []
    for label, page_indices in parts:
        writer = PdfWriter()
        for p_idx in page_indices:
            writer.add_page(reader.pages[p_idx])
        filename = f"{slugify(label)}.pdf"
        out_path = os.path.join(output_dir, filename)
        with open(out_path, "wb") as f:
            writer.write(f)
        result.append({
            "instrumento": label,
            "slug": slugify(label),
            "filename": filename,
            "pages": len(page_indices),
        })

    return result


def main():
    if len(sys.argv) < 3:
        print(json.dumps({"ok": False, "error": "Usage: split_partes_pdf.py <input.pdf> <output_dir>"}))
        sys.exit(1)

    input_pdf = sys.argv[1]
    output_dir = sys.argv[2]

    try:
        try:
            import pymupdf  # noqa: F401
            parts = split_with_pymupdf(input_pdf, output_dir)
        except ImportError:
            parts = split_with_pypdf(input_pdf, output_dir)

        print(json.dumps({"ok": True, "parts": parts}, ensure_ascii=False))
    except Exception as e:
        print(json.dumps({"ok": False, "error": str(e)}, ensure_ascii=False))
        sys.exit(1)


if __name__ == "__main__":
    main()
