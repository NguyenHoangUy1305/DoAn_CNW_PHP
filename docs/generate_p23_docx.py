import docx
from docx.shared import Pt, Inches, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.oxml import parse_xml
from docx.oxml.ns import nsdecls

doc = docx.Document()

for section in doc.sections:
    section.top_margin = Inches(0.79)
    section.bottom_margin = Inches(0.79)
    section.left_margin = Inches(1.18)
    section.right_margin = Inches(0.79)

with open('d:/Ky1_Nam4_NguyenHoangUy/PHP/DoAnCongNgheWeb/docs/BAO_CAO_DO_AN_CONG_NGHE_WEB_UI_STORE_FINAL.md', 'r', encoding='utf-8') as f:
    text = f.read()

p2_pos = text.find('# PHẦN 2: PHÂN TÍCH HỆ THỐNG')
p4_pos = text.find('# PHẦN 4: TỔNG KẾT VÀ HƯỚNG PHÁT TRIỂN')

p23_text = text[p2_pos:p4_pos]
lines = p23_text.split('\n')

in_code = False
code_lines = []
table_rows = []

def flush_table(rows):
    if not rows: return
    parsed = []
    for r in rows:
        cells = [c.strip() for c in r.split('|')[1:-1]]
        if cells and not all(c.startswith('---') or c.startswith(':---') for c in cells):
            parsed.append(cells)
    if not parsed: return
    num_cols = max(len(r) for r in parsed)
    tbl = doc.add_table(rows=len(parsed), cols=num_cols)
    tbl.alignment = WD_TABLE_ALIGNMENT.CENTER
    tbl.style = 'Table Grid'
    for i, row_data in enumerate(parsed):
        for j in range(num_cols):
            val = row_data[j] if j < len(row_data) else ''
            cell = tbl.cell(i, j)
            cell.text = val
            p = cell.paragraphs[0]
            p.paragraph_format.line_spacing = 1.15
            p.paragraph_format.space_before = Pt(2)
            p.paragraph_format.space_after = Pt(2)
            for run in p.runs:
                run.font.name = 'Times New Roman'
                run.font.size = Pt(9.5)
                if i == 0:
                    run.bold = True
            if i == 0:
                shading = parse_xml(r'<w:shd {} w:fill="F2F4F7"/>'.format(nsdecls('w')))
                cell._tc.get_or_add_tcPr().append(shading)
    p_sep = doc.add_paragraph()
    p_sep.paragraph_format.space_after = Pt(4)

def flush_code(lines):
    if not lines: return
    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(4)
    p.paragraph_format.space_after = Pt(4)
    p.paragraph_format.left_indent = Inches(0.2)
    p.paragraph_format.right_indent = Inches(0.2)
    shading = parse_xml(r'<w:shd {} w:fill="F8F9FA"/>'.format(nsdecls('w')))
    p._p.get_or_add_pPr().append(shading)
    run = p.add_run('\n'.join(lines))
    run.font.name = 'Consolas'
    run.font.size = Pt(8.5)
    run.font.color.rgb = RGBColor(50, 50, 50)

i = 0
while i < len(lines):
    line = lines[i].rstrip()
    if line.startswith('```'):
        if in_code:
            flush_code(code_lines)
            code_lines = []
            in_code = False
        else:
            in_code = True
            code_lines = []
        i += 1
        continue
    if in_code:
        code_lines.append(line)
        i += 1
        continue
    if line.startswith('|'):
        table_rows.append(line)
        i += 1
        continue
    else:
        if table_rows:
            flush_table(table_rows)
            table_rows = []
    
    if not line:
        i += 1
        continue
    
    if line.startswith('# '):
        p = doc.add_paragraph()
        run = p.add_run(line[2:])
        run.bold = True
        run.font.name = 'Times New Roman'
        run.font.size = Pt(15)
        run.font.color.rgb = RGBColor(0, 32, 96)
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p.paragraph_format.space_before = Pt(14)
        p.paragraph_format.space_after = Pt(6)
    elif line.startswith('## '):
        p = doc.add_paragraph()
        run = p.add_run(line[3:])
        run.bold = True
        run.font.name = 'Times New Roman'
        run.font.size = Pt(13.5)
        run.font.color.rgb = RGBColor(0, 32, 96)
        p.paragraph_format.space_before = Pt(12)
        p.paragraph_format.space_after = Pt(4)
    elif line.startswith('### '):
        p = doc.add_paragraph()
        run = p.add_run(line[4:])
        run.bold = True
        run.font.name = 'Times New Roman'
        run.font.size = Pt(12.5)
        p.paragraph_format.space_before = Pt(8)
        p.paragraph_format.space_after = Pt(3)
    elif line.startswith('#### '):
        p = doc.add_paragraph()
        run = p.add_run(line[5:])
        run.bold = True
        run.font.name = 'Times New Roman'
        run.font.size = Pt(12)
        p.paragraph_format.space_before = Pt(6)
        p.paragraph_format.space_after = Pt(2)
    elif line.startswith('- ') or line.startswith('* '):
        p = doc.add_paragraph(style='List Bullet')
        run = p.add_run(line[2:])
        run.font.name = 'Times New Roman'
        run.font.size = Pt(12)
        p.paragraph_format.line_spacing = 1.25
        p.paragraph_format.space_after = Pt(2)
    elif line.startswith('---'):
        pass
    else:
        p = doc.add_paragraph()
        run = p.add_run(line)
        run.font.name = 'Times New Roman'
        run.font.size = Pt(12)
        p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
        p.paragraph_format.line_spacing = 1.25
        p.paragraph_format.space_after = Pt(4)
    i += 1

if table_rows:
    flush_table(table_rows)

out_path = 'd:/Ky1_Nam4_NguyenHoangUy/PHP/DoAnCongNgheWeb/docs/PHAN_2_VA_3_PHAN_TICH_VA_THIET_KE.docx'
doc.save(out_path)
print('SUCCESS_SAVED_P23_DOCX_AT:', out_path)
