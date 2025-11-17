#!/usr/bin/env python3
# -*- coding: utf-8 -*-

import sys
import os
import re
import json
import traceback
import pdfplumber

# ---------------------------------------------------------
#   Receive file path from Laravel
# ---------------------------------------------------------
if len(sys.argv) < 2:
    print("ERROR: No file path provided", file=sys.stderr)
    sys.exit(1)

file_path = sys.argv[1]

# ---------------------------------------------------------
# Check file existence and size
# ---------------------------------------------------------
if not os.path.exists(file_path):
    print(f"ERROR: File not found at {file_path}", file=sys.stderr)
    sys.exit(1)

size = os.path.getsize(file_path)
if size == 0:
    print(f"ERROR: File is empty ({file_path})", file=sys.stderr)
    sys.exit(1)

print(f" Reading PDF: {file_path} ({size} bytes)", file=sys.stderr)

# ---------------------------------------------------------
# Initialize result structure
# ---------------------------------------------------------
result = {
    "Header Information": {},
    "PO Line Details": {},
    "Size Breakdown Table": []
}

try:
    # ---------------------------------------------------------
    # Extract text from PDF
    # ---------------------------------------------------------
    text_content = ""
    with pdfplumber.open(file_path) as pdf:
        for page in pdf.pages:
            page_text = page.extract_text()
            if page_text:
                text_content += page_text + "\n"
    
    clean_text = re.sub(r"\s+", " ", text_content)
    print(f" Extracted text length: {len(clean_text)}", file=sys.stderr)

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

    result["Header Information"] = header_info

    # ---------------------------------------------------------
    # PO LINE DETAILS (existing working code)
    # ---------------------------------------------------------
    print(" Extracting PO Line details...", file=sys.stderr)
    
    po_line_data = {}
    # first part
    po_line_match = re.search(r'(\d{5})\s+(\S+)\s+([A-Z\s]+[A-Z])\s+(\w+)\s+(\w+)\s+(\w+)\s+([\d,]+)\s+(\w+)\s+([\d.]+)\s+([\d,]+\.?\d*)', clean_text)
    
    if po_line_match:
        po_line_data = {
            "PO Line": po_line_match.group(1),
            "color": po_line_match.group(2),
            "clr_addt_name": po_line_match.group(3).strip(),
            "Gender": po_line_match.group(4),
            "Storage Location": po_line_match.group(5),
            "ship_mode": po_line_match.group(6),
            "Quantity": po_line_match.group(7),
            "UOM": po_line_match.group(8),
            "selling_fob": po_line_match.group(9),
            "Cost": po_line_match.group(10)
        }
        print(" PO Line basic data extracted", file=sys.stderr)
    else:
        # scond part
        po_line_pattern = re.compile(
            r'([A-Z\s]+)\s+'           # Color (letters and spaces)
            r'(\d{5})\s+'              # PO Line
            r'(\S+)\s+'                # Material
            r'(\w+)\s+'                # Gender
            r'(\w+)\s+'                # Storage Location
            r'(\w+)\s+'                # Mode
            r'([\d,]+)\s+'             # Quantity
            r'(\w+)\s+'                # UOM
            r'([\d.]+)\s+'             # Unit Price
            r'([\d,]+\.?\d*)\s+'       # Cost
            r'(\w+)'                   # RS
        )

        matches = po_line_pattern.findall(clean_text)

        for m in matches:
            po_line_data = {
                "clr_addt_name": m[0].strip(),
                "PO Line": m[1],
                "color": m[2],
                "Gender": m[3],
                "Storage Location": m[4],
                "ship_mode": m[5],
                "Quantity": int(m[6].replace(',', '')),
                "UOM": m[7],
                "selling_fob": float(m[8]),
                "Cost": float(m[9].replace(',', '')),
                "Currency": m[10]
            }
        
    # Additional details
    additional_fields = {
        "Short Description": r'Short Description:\s*([^,]+?T3[^,]+?)(?=\s|$)',
        "Brand": r'Brand:\s*([^,]+?)(?=\s|$)',
        "Board": r'Board:\s*([^,]+?)(?=\s|$)',
        "PLM Product No": r'PLM Product No\.?:\s*([^,]+?)(?=\s|$)',
        "vendor_booking_flag": r'Vendor Booking Flag\s*=\s*([^,]+?)(?=\s|$)',
        "Pack Method": r'Pack Method:\s*([^,]+?)(?=\s|$)',
        "Fabric Concept": r'Fabric Concept:\s*([^,]*?)(?=\s|$)'
    }
    
    for field, pattern in additional_fields.items():
        match = re.search(pattern, clean_text)
        if match:
            value = match.group(1).strip()
            if value:
                po_line_data[field] = value
                print(f"{field}: {value}", file=sys.stderr)
    
    result["PO Line Details"] = po_line_data

    # ---------------------------------------------------------
    # SIZE BREAKDOWN (existing working code)
    # ---------------------------------------------------------
    print(" Extracting size breakdown...", file=sys.stderr)
    
    # size_pattern = r'(\d+\s+\d+)\s+(\d+)\s+(\d+)\s+([\d,]+)\s+(\w+)\s+([\d.]+)\s+([\d,]+\.\d{2})'
    # size_pattern = r'(\d+)\s+(\d+)\s+(\d{12})\s+(\d+)\s+(\w+)\s+([\d.]+)\s+([\d,]+\.\d{2})\s+(\d{4}-\d{2}-\d{2})\s+(\d{4}-\d{2}-\d{2})\s+(\d{4}-\d{2}-\d{2})\s+([\d.]+)'
    # size_pattern = r'(\d+)\s+(\d{12})\s+(\d+)\s+([\d,]+)\s+(EACH)\s+([\d.]+)\s+([\d,]+\.\d{2})\s+(\d{4}-\d{2}-\d{2})\s+(\d{4}-\d{2}-\d{2})\s+(\d{4}-\d{2}-\d{2})\s+([\d.]+)'
    size_pattern = r'(\d+(?:\s+\d+)*)\s+(\d{12})\s+(\d+)\s+([\d,]+)\s+(EACH)\s+([\d.]+)\s+([\d,]+\.\d{2})\s+(\d{4}-\d{2}-\d{2})\s+(\d{4}-\d{2}-\d{2})\s+(\d{4}-\d{2}-\d{2})\s+([\d.]+)'
    matches = re.findall(size_pattern, clean_text)
    
    for match in matches:
        size_data = {
            "Size": match[0],
            # "UPC": match[1],
            # "Label": match[2],
            "Quantity": match[3],
            "UOM": match[4],
            "Unit Price": match[5],
            # "Cost": match[6],
            "Ex-factory": match[7]
        }
        result["Size Breakdown Table"].append(size_data)
    
    if matches:
        print(f" Found {len(matches)} size rows", file=sys.stderr)

    # ---------------------------------------------------------
    # CLEAN DATA
    # ---------------------------------------------------------
    result["Header Information"] = {k: v for k, v in result["Header Information"].items() if v and str(v).strip()}
    result["PO Line Details"] = {k: v for k, v in result["PO Line Details"].items() if v and str(v).strip()}
    
    print(" Data extraction completed successfully!", file=sys.stderr)

except Exception as e:
    print(f"CRITICAL ERROR: {e}", file=sys.stderr)
    traceback.print_exc(file=sys.stderr)
    result["error"] = str(e)

# ---------------------------------------------------------
# OUTPUT JSON
# ---------------------------------------------------------
print(json.dumps(result, indent=2))