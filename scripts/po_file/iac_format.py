import sys
import os
import re
import json
import pdfplumber

def extract_country(delivery_address):
    if not delivery_address:
        return None
    parts = delivery_address.split(",")
    return parts[-1].strip() if parts else None

# -------------------------------------------------
# Validate input
# -------------------------------------------------
if len(sys.argv) < 2:
    print(json.dumps({"error": "No file path provided"}))
    sys.exit(1)

file_path = sys.argv[1]

if not os.path.exists(file_path):
    print(json.dumps({"error": "File not found"}))
    sys.exit(1)

lines = []
full_text = ""
items = []

# -------------------------------------------------
# Extract text
# -------------------------------------------------
with pdfplumber.open(file_path) as pdf:
    pages = pdf.pages
    for page in pages:
        text = page.extract_text()
        if text:
            full_text += text + "\n"
            lines.extend(text.split("\n"))

# -------------------------------------------------
# TABLE DATA (WORKING – DO NOT TOUCH)
# -------------------------------------------------
for line in lines:
    line = re.sub(r"\s+", " ", line).strip()

    if not re.match(r"^\d{5,}-\d+ .* (FOB|EXW|CIF|DAP)$", line):
        continue

    parts = line.split(" ")
    pc9 = parts[0]
    inco_terms = parts[-1]
    qty = parts[-2]

    if not qty.isdigit():
        continue

    tail = parts[:-2]

    if len(tail) >= 3 and len(tail[-1]) <= 3 and len(tail[-2]) <= 3:
        size = f"{tail[-2]} {tail[-1]}"
        description = " ".join(tail[1:-2])
    else:
        size = tail[-1]
        description = " ".join(tail[1:-1])

    items.append({
        "pc9": pc9,
        "description": description,
        "size": size,
        "qty": qty,
        "inco_terms": inco_terms
    })

# -------------------------------------------------
# HEADER DATA
# -------------------------------------------------
result = {
    "po_no": None,
    "season": None,
    "vendor": None,
    "pc9": sorted(set(i["pc9"] for i in items)),
    "description": sorted(set(i["description"] for i in items)),
    "exf_date": None,
    "delivery_address": None,
    "country": None,
    "ship_mode": None,
    "selling_fob": None,
    "items": items
}

# -------------------------------------------------
# HEADER FIELDS
# -------------------------------------------------
m = re.search(r"Purchase Order\s*#\s*(IAC-\d+)", full_text, re.I)
if m:
    result["po_no"] = m.group(1)

m = re.search(r"Season\s+([A-Z0-9\-]+)", full_text)
if m:
    result["season"] = m.group(1)

for l in lines:
    if l.strip().startswith("Vendor "):
        result["vendor"] = l.replace("Vendor", "").strip()
        break

m = re.search(r"\b\d{2}-[A-Za-z]{3}-\d{2}\b", full_text)
if m:
    result["exf_date"] = m.group(0)

# -------------------------------------------------
# DELIVERY ADDRESS
# -------------------------------------------------
addr_lines = []
capture = False

for l in lines:
    if result["exf_date"] and result["exf_date"] in l:
        capture = True
        continue

    if capture:
        if l.startswith("PC9 Description"):
            break
        if re.match(r"^\d{5,}-\d+", l):
            continue
        if l.strip():
            addr_lines.append(l.strip())

if addr_lines:
    result["delivery_address"] = "\n".join(addr_lines)
    result["country"] = extract_country(result["delivery_address"])

for l in lines:
    m = re.search(
        r"Sourcing\s*Type\s*[-–]\s*Ship\s*by\s*(Sea|Air|Road|Rail)",
        l,
        re.I
    )
    if m:
        result["ship_mode"] = m.group(1).upper()
        break
# -------------------------------------------------
# PO UNIT PRICE (FINAL — BASED ON YOUR RULE)
# -------------------------------------------------
for l in lines:
    l_strip = l.strip()

    # Normalize commas for safe parsing
    clean = l_strip.replace(",", "")

    # Look for: QTY  UNIT_PRICE  TOTAL_VALUE
    nums = re.findall(r"\d+\.\d{2}", clean)

    if len(nums) >= 2:
        # First decimal is unit price
        result["selling_fob"] = nums[0]
        break

# -------------------------------------------------
# Output JSON
# -------------------------------------------------
print(json.dumps(result))
