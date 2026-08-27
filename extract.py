import urllib.request, re
html = urllib.request.urlopen('https://dayos.com').read().decode('utf-8')
urls = set(re.findall(r'https?://[^\s\"\'\>]+?\.(?:mp4|webm|png|jpg|webp)', html))
for u in urls:
    if 'mp4' in u or 'webm' in u:
        print("VIDEO:", u)
    elif 'dayos' in u or 'vercel' in u or 'sanity' in u:
        print("IMAGE:", u)
