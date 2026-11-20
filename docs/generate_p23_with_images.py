import os, docx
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

img_map = {
    '2.1.1': ('d:/Ky1_Nam4_NguyenHoangUy/PHP/DoAnCongNgheWeb/docs/images/uc_tongquan.png', 6.0, 'Hình 2.1: Sơ đồ Use Case Tổng quan Hệ thống UI Store'),
    '2.1.2': ('d:/Ky1_Nam4_NguyenHoangUy/PHP/DoAnCongNgheWeb/docs/images/uc_khachhang.png', 5.5, 'Hình 2.2: Sơ đồ Use Case Chi tiết Phân hệ Khách hàng'),
    '2.1.3': ('d:/Ky1_Nam4_NguyenHoangUy/PHP/DoAnCongNgheWeb/docs/images/uc_nhanvien.png', 5.5, 'Hình 2.3: Sơ đồ Use Case Chi tiết Phân hệ Nhân viên'),
    '2.1.4': ('d:/Ky1_Nam4_NguyenHoangUy/PHP/DoAnCongNgheWeb/docs/images/uc_quantrivien.png', 5.5, 'Hình 2.4: Sơ đồ Use Case Chi tiết Phân hệ Quản trị viên'),
    '2.2.2': ('d:/Ky1_Nam4_NguyenHoangUy/PHP/DoAnCongNgheWeb/docs/images/so_do_lop_class_diagram_full_14_classes.png', 6.0, 'Hình 2.5: Sơ đồ Lớp (Class Diagram) Hệ thống UI Store'),
    '3.1.1': ('d:/Ky1_Nam4_NguyenHoangUy/PHP/DoAnCongNgheWeb/docs/images/erd_phpmyadmin.jpg', 6.2, 'Hình 3.1: Sơ đồ Thực thể Liên kết (ERD) xuất từ phpMyAdmin Designer'),
    '3.3.2': ('d:/Ky1_Nam4_NguyenHoangUy/PHP/DoAnCongNgheWeb/docs/images/sequence_donhang.png', 6.0, 'Hình 3.2: Sơ đồ Tuần tự (Sequence Diagram) Quy trình Đặt hàng và Kích hoạt Bảo hành')
}

current_subsection = ''
in_code = False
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

def insert_diagram(sub):
    if sub in img_map:
        path, width, caption = img_map[sub]
        if os.path.exists(path):
            p_img = doc.add_paragraph()
            p_img.alignment = WD_ALIGN_PARAGRAPH.CENTER
            p_img.paragraph_format.space_before = Pt(8)
            p_img.paragraph_format.space_after = Pt(4)
            p_img.add_run().add_picture(path, width=Inches(width))
            
            p_cap = doc.add_paragraph()
            p_cap.alignment = WD_ALIGN_PARAGRAPH.CENTER
            p_cap.paragraph_format.space_before = Pt(2)
            p_cap.paragraph_format.space_after = Pt(10)
            run_cap = p_cap.add_run(caption)
            run_cap.italic = True
            run_cap.font.name = 'Times New Roman'
            run_cap.font.size = Pt(10.5)

i = 0
while i < len(lines):
    line = lines[i].rstrip()
    
    # Detect subsections
    for sub in img_map.keys():
        if sub in line and (line.startswith('### ') or line.startswith('## ')):
            current_subsection = sub
            break
            
    if line.startswith('```'):
        if in_code:
            in_code = False
            # Insert corresponding diagram image
            insert_diagram(current_subsection)
        else:
            in_code = True
        i += 1
        continue
        
    if in_code:
        # Skip raw code text because we insert image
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

out_path = 'd:/Ky1_Nam4_NguyenHoangUy/PHP/DoAnCongNgheWeb/docs/PHAN_2_VA_3_HOAN_CHINH_FULL_SO_DO.docx'
doc.save(out_path)
print('SUCCESS_SAVED_P23_WITH_EMBEDDED_IMAGES_AT:', out_path)
