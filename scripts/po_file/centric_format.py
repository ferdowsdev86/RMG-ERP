#!/usr/bin/env python3
# -*- coding: utf-8 -*-

import sys
import os
import re
import json
import pdfplumber

# -------------------------------------------------
# Validate input
# -------------------------------------------------
if len(sys.argv) < 2:
    print(json.dumps({"error": "No file path"}))
    sys.exit(1)

file_path = sys.argv[1]
if not os.path.exists(file_path):
    print(json.dumps({"error": "File not found"}))
    sys.exit(1)

lines = []
full_text = ""

# -------------------------------------------------
# Extract PDF text
# -------------------------------------------------
with pdfplumber.open(file_path) as pdf:
    for page in pdf.pages:
        text = page.extract_text()
        if text:
            full_text += text + "\n"
            lines.extend([l.strip() for l in text.split("\n") if l.strip()])

clean_text = re.sub(r"\s+", " ", full_text)

# ---------------------------------------------------------
# EXTRACT ALL HEADER FIELDS
# ---------------------------------------------------------
print(" Extracting header information...", file=sys.stderr)

header_info = {}

working_fields = {
    "po_no": r"Purchase Order\s+Number[\s\S]{0,50}?(\d{6,})",
    # "Purchase Order Date": r"Purchase Order Date\s+(\d{4}-\d{2}-\d{2})",
    # "Modified Date": r"Modified Date\s+(\d{4}-\d{2}-\d{2})",
    # "Total Quantity": r"Total.*?Qty\s+([\d,]+)",
    # "Total Cost": r"(?:Total Cost|Order Total)\s+([\d,]+\.\d{2})",
    # "Incoterm": r"Incoterm\s+([A-Z]+[^\n]*?BANGLADESH)",
    # "Port of Export": r"Port of Export\s+([A-Z]+)",
    # "Port Of Entry": r"Port Of Entry[\s\S]{0,40}?Division\s+[A-Za-z0-9]+\s+([A-Z0-9\-]+,\s*[A-Z]{2})",
    "season_code": r"Season\s+([A-Z]{2}\d{2})",
    # "Division": r"Division\s+([A-Za-z0-9]+)",
    "remarks": r"Reference\s*#\/POW\s*#[\s\S]{0,50}?(\d{6,})",
    # "Ex Port": r"Ex Port\s+(\d{4}-\d{2}-\d{2})",
    # "Freight Pay Method": r"Freight Pay Method\s+([A-Za-z]+)",
    # "Country Of Origin": r"Country Of Origin\s+([A-Z]+)",
    # "First Sale": r"First Sale\s+([A-Za-z]+)",
    "label_printing_flag": r"Label Printing Flag[\s\S]{0,60}?\b(Yes|No)\b(?=\s+Payment\s+Terms)",
    # "Payment Terms": r"Payment Terms\s+([A-Z0-9]+)",
    # "Payment Terms Description": r"Payment Terms Description\s+([A-Za-z\s]+)",
    # "Sourcing Office Code": r"Sourcing Office\s+([A-Z]{2})",
    # "Sourcing Office": r"Sourcing Office\s+[A-Z]{2}\s+([^,]+)",
    # "Sourcing Office Description": r"Sourcing Office Description\s+([^,]+)",
    "inco_term": r"PO Type\s+([A-Z]+)"
}

for field, pattern in working_fields.items():
    match = re.search(pattern, clean_text, re.IGNORECASE)
    if match:
        header_info[field] = match.group(1).strip()
        print(f"{field}: {match.group(1)}", file=sys.stderr)
# ---------------------------------------------------------
# FIXED: SPECIFIC EXTRACTION FOR MISSING FIELDS
# ---------------------------------------------------------

# FIXED: Shipment Method - Multiple specific patterns
print("Looking for Shipment Method...", file=sys.stderr)
shipment_method = None
shipment_pattern = r'Shipment Method[\s:–-]*(?:[\d\s\-\/]+)*([A-Za-z]+)'
shipment_match = re.search(shipment_pattern, clean_text, re.IGNORECASE)
if shipment_match:
    shipment_method = shipment_match.group(1).strip()
    print(f"Shipment Method found: {shipment_method}", file=sys.stderr)
if shipment_method:
    header_info["Shipment Method"] = shipment_method
else:
    print("Shipment Method not found", file=sys.stderr)
    # Debug: Show context around Shipment Method
    ship_index = clean_text.find("Shipment Method")
    if ship_index != -1:
        print(f" Shipment Method context: ...{clean_text[ship_index-30:ship_index+50]}...", file=sys.stderr)

# FIXED: Ex-Factory - Multiple specific patterns
print(" Looking for Ex-Factory...", file=sys.stderr)
ex_factory = None
pattern = r'Ex-Factory[\s\S]{0,50}?(\d{4}-\d{2}-\d{2})'

ex_factory_match = re.search(pattern, clean_text, re.IGNORECASE)
if ex_factory_match:
    ex_factory = ex_factory_match.group(1)
    print(f"Ex-Factory found: {ex_factory}", file=sys.stderr)
if ex_factory:
    header_info["po_ex_fty"] = ex_factory
else:
    print("Ex-Factory not found", file=sys.stderr)
    # Debug: Show context around Ex-Factory
    ex_index = clean_text.find("Ex-Factory")
    if ex_index != -1:
        print(f" Ex-Factory context: ...{clean_text[ex_index-30:ex_index+50]}...", file=sys.stderr)
    else:
        # Also check for Ex.Factory
        ex_index = clean_text.find("Ex.Factory")
        if ex_index != -1:
            print(f" Ex.Factory context: ...{clean_text[ex_index-30:ex_index+50]}...", file=sys.stderr)


# -------------------------------------------------
# PO LINES (UNCHANGED – WORKING)
# -------------------------------------------------
# po_lines = []

# po_line_pattern = re.compile(
#     r"(000\d+)\s+(\S+)\s+([A-Z0-9 ]+?)\s+Mens\s+\w+\s+\w+\s+([\d,]+)\s+EACH\s+([\d.]+)",
#     re.I
# )

# matches = list(po_line_pattern.finditer(clean_text))

# for idx, m in enumerate(matches):
#     po_line_no = m.group(1)
#     material = m.group(2)
#     color = m.group(3).strip()
#     qty = int(m.group(4).replace(",", ""))
#     unit_price = float(m.group(5))

#     start = m.end()
#     end = matches[idx + 1].start() if idx + 1 < len(matches) else len(clean_text)
#     block = clean_text[start:end]

#     sizes = []

#     size_pattern = re.compile(
#         r"(\d+\s+\d+|\d+)\s+\d+\s+\d+\s+([\d,]+)\s+EACH\s+([\d.]+)\s+([\d,]+\.\d{2})\s+(\d{4}-\d{2}-\d{2})",
#         re.I
#     )

#     for s in size_pattern.findall(block):
#         sizes.append({
#             "size": s[0].strip(),
#             "qty": int(s[1].replace(",", "")),
#             "unit_price": float(s[2]),
#             "cost": float(s[3].replace(",", "")),
#             "ex_factory": s[4]
#         })

#     po_lines.append({
#         "po_line": po_line_no,
#         "material": material,
#         "color": color,
#         "quantity": qty,
#         "unit_price": unit_price,
#         "sizes": sizes
#     })

po_lines = []

po_line_pattern = re.compile(
    r"""
    (000\d+)                    # PO Line
    \s+
    (\d{5,}[A-Z0-9\-]+)          # Material (dynamic)
    \s+
    (.+?)                       # Color + Gender + Location + Mode
    \s+
    ([\d,]+)                    # Quantity
    \s+
    EACH
    \s+
    (\d+\.\d+)                  # Unit Price
    (?:\s+[\d,]+\.\d{2})?       # OPTIONAL Cost
    """,
    re.VERBOSE | re.IGNORECASE | re.DOTALL
)

matches = list(po_line_pattern.finditer(clean_text))

for idx, m in enumerate(matches):
    po_line_no = m.group(1)
    material = m.group(2)
    middle = m.group(3).strip()
    qty = int(m.group(4).replace(",", ""))
    unit_price = float(m.group(5))

    # -----------------------------
    # SPLIT COLOR / GENDER / LOCATION / MODE
    # -----------------------------
    tokens = middle.split()

    color = middle
    gender = None
    storage_location = None
    ship_mode = None

    if len(tokens) >= 4:
        ship_mode = tokens[-1]           # Ocean / Air / Road
        storage_location = tokens[-2]
        gender = tokens[-3]
        color = " ".join(tokens[:-3])

    # -----------------------------
    # BLOCK FOR SIZE EXTRACTION
    # -----------------------------
    start = m.end()
    end = matches[idx + 1].start() if idx + 1 < len(matches) else len(clean_text)
    block = clean_text[start:end]

    sizes = []

    size_pattern = re.compile(
        r"""
        (\d+\s+\d+|\d+)           # Size (single or double)
        \s+\d+                    # UPC
        \s+\d+                    # Eaches per carton
        \s+([\d,]+)               # Quantity
        \s+EACH
        \s+([\d.]+)               # Unit price
        \s+([\d,]+\.\d{2})        # Cost
        \s+(\d{4}-\d{2}-\d{2})    # Ex factory
        """,
        re.VERBOSE | re.IGNORECASE
    )

    for s in size_pattern.findall(block):
        sizes.append({
            "size": s[0].strip(),
            "qty": int(s[1].replace(",", "")),
            "unit_price": float(s[2]),
            "cost": float(s[3].replace(",", "")),
            "ex_factory": s[4]
        })

    # -----------------------------
    # FINAL PO LINE OBJECT
    # -----------------------------
    po_line_data = {
        "po_line": po_line_no,
        "material": material,
        "color": color,
        "gender": gender,
        "storage_location": storage_location,
        "ship_mode": ship_mode,
        "quantity": qty,
        "unit_price": unit_price,
        "sizes": sizes
    }

    # -------------------------------------------------
    # ADDITIONAL FIELDS (PO-LINE LEVEL)
    # -------------------------------------------------
    additional_fields = {
        "short_description": r'Short Description:\s*([^,]+?)(?=\s|$)',
        "brand": r'Brand:\s*([^,]+?)(?=\s|$)',
        "board": r'Board:\s*([^,]+?)(?=\s|$)',
        "plm_product_no": r'PLM Product No\.?:\s*([^,]+?)(?=\s|$)',
        "vendor_booking_flag": r'Vendor Booking Flag\s*=\s*(Yes|No)',
        "pack_method": r'Pack Method:\s*([^,]+?)(?=\s|$)',
        "fabric_concept": r'Fabric Concept:\s*([^,]*?)(?=\s|$)'
    }

    for field, pattern in additional_fields.items():
        match = re.search(pattern, block, re.I)
        if match:
            po_line_data[field] = match.group(1).strip()

    po_lines.append(po_line_data)

# -------------------------------------------------
# FINAL OUTPUT
# -------------------------------------------------
result = {
    "header": header_info,
    "lines": po_lines
}

print(json.dumps(result, indent=2))
