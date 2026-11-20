import glob, os

files = glob.glob('d:/Ky1_Nam4_NguyenHoangUy/PHP/DoAnCongNgheWeb/admin/**/index.php', recursive=True)
for f in files:
    with open(f, 'r', encoding='utf-8', errors='ignore') as fp:
        content = fp.read()
    if 'xoa' in content and 'case' in content:
        has_pwd = 'admin_password' in content
        rel = os.path.relpath(f, 'd:/Ky1_Nam4_NguyenHoangUy/PHP/DoAnCongNgheWeb')
        print(f'{rel}: has_admin_password = {has_pwd}')
