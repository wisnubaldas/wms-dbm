import os
import requests
from bs4 import BeautifulSoup
from urllib.parse import urljoin


def download_pdfs(url, folder_tujuan="pdf_unduhan"):
    """
    Fungsi untuk mencari dan mengunduh semua file PDF dari sebuah URL.
    """
    # 1. Buat folder untuk menyimpan PDF jika belum ada
    if not os.path.exists(folder_tujuan):
        os.makedirs(folder_tujuan)
        print(f"Membuat folder: {folder_tujuan}")

    try:
        # 2. Mengambil konten halaman web
        print(f"Mengakses {url} ...")
        response = requests.get(url)
        response.raise_for_status()  # Memastikan request sukses (status 200)
    except requests.exceptions.RequestException as e:
        print(f"Error saat mengakses URL: {e}")
        return

    # 3. Parsing HTML menggunakan BeautifulSoup
    soup = BeautifulSoup(response.text, "html.parser")

    # 4. Mencari semua tag <a> (anchor/link) yang memiliki atribut 'href'
    links = soup.find_all("a", href=True)

    jumlah_unduhan = 0

    for link in links:
        href = link["href"]

        # 5. Cek apakah link mengarah ke file .pdf
        if href.lower().endswith(".pdf"):
            # Menyatukan URL dasar dengan link relatif (jika web menggunakan path relatif)
            pdf_url = urljoin(url, href)

            # Mengambil nama file dari URL
            nama_file = os.path.basename(pdf_url)
            path_file = os.path.join(folder_tujuan, nama_file)

            print(f"Mengunduh: {nama_file} ...")

            try:
                # 6. Proses mengunduh file PDF
                pdf_response = requests.get(pdf_url)
                pdf_response.raise_for_status()

                # Menyimpan file ke penyimpanan lokal
                with open(path_file, "wb") as file:
                    file.write(pdf_response.content)
                print(f"  -> Sukses disimpan di {path_file}")
                jumlah_unduhan += 1

            except requests.exceptions.RequestException as e:
                print(f"  -> Gagal mengunduh {nama_file}: {e}")

    print(f"\nSelesai! Berhasil mengunduh {jumlah_unduhan} file PDF.")


# ==========================================
# CONTOH PENGGUNAAN
# ==========================================
if __name__ == "__main__":
    # Ganti URL ini dengan website yang ingin Anda scrape
    target_url = "https://www.beacukai.go.id/btki-dan-tarif"

    # Jalankan fungsi
    download_pdfs(target_url, folder_tujuan="hasil_scraping_pdf")
