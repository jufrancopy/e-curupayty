#!/usr/bin/env python3
"""
Merges an ordered list of PDF files into a single PDF for printing.
Usage: python3 scripts/merge_pdfs.py <output.pdf> <input1.pdf> [input2.pdf ...]
"""
import json
import os
import sys


def merge_with_pypdf(output_pdf: str, inputs: list[str]) -> int:
    from pypdf import PdfReader, PdfWriter

    writer = PdfWriter()
    total_pages = 0
    for path in inputs:
        reader = PdfReader(path)
        for page in reader.pages:
            writer.add_page(page)
            total_pages += 1

    os.makedirs(os.path.dirname(os.path.abspath(output_pdf)), exist_ok=True)
    with open(output_pdf, "wb") as f:
        writer.write(f)
    return total_pages


def merge_with_pymupdf(output_pdf: str, inputs: list[str]) -> int:
    import pymupdf

    out_doc = pymupdf.open()
    for path in inputs:
        src = pymupdf.open(path)
        out_doc.insert_pdf(src)
        src.close()

    total_pages = len(out_doc)
    os.makedirs(os.path.dirname(os.path.abspath(output_pdf)), exist_ok=True)
    out_doc.save(output_pdf)
    out_doc.close()
    return total_pages


def main():
    if len(sys.argv) < 3:
        print(json.dumps({"ok": False, "error": "Usage: merge_pdfs.py <output.pdf> <input1.pdf> ..."}))
        sys.exit(1)

    output_pdf = sys.argv[1]
    inputs = [p for p in sys.argv[2:] if os.path.isfile(p)]
    if not inputs:
        print(json.dumps({"ok": False, "error": "No valid input PDF files found."}))
        sys.exit(1)

    try:
        try:
            import pypdf  # noqa: F401
            pages = merge_with_pypdf(output_pdf, inputs)
        except ImportError:
            pages = merge_with_pymupdf(output_pdf, inputs)

        print(json.dumps({"ok": True, "files": len(inputs), "pages": pages}))
    except Exception as e:
        print(json.dumps({"ok": False, "error": str(e)}))
        sys.exit(1)


if __name__ == "__main__":
    main()
