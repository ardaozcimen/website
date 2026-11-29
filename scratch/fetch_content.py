import requests
from bs4 import BeautifulSoup
import urllib3
urllib3.disable_warnings()

urls = [
    "https://novafertil.com/laboratuvarimiz/",
    "https://novafertil.com/novafertile-gelirken/",
    "https://novafertil.com/kisisel-verilerin-korunmasi-ve-gizlilik-politikasi/",
    "https://novafertil.com/kisisel-verilerin-islenmesi-aydinlatma-metni/"
]

for url in urls:
    try:
        resp = requests.get(url, verify=False, headers={'User-Agent': 'Mozilla/5.0'})
        soup = BeautifulSoup(resp.text, 'html.parser')
        
        main_content = soup.find('main') or soup.find('div', class_='elementor-widget-theme-post-content')
        
        if main_content:
            filename = url.strip('/').split('/')[-1] + '.txt'
            with open(filename, 'w', encoding='utf-8') as f:
                f.write(main_content.get_text(separator='\n', strip=True))
            print(f"Saved {filename}")
        else:
            print(f"Could not find main content for {url}")
    except Exception as e:
        print(f"Error fetching {url}: {e}")

