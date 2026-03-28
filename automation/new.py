import sys
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.common.keys import Keys
import time
import shutil
import zipfile


#gets date from command line arguments.
#final = sys.argv[1];
final = "07062022";
print(final);
#generates link 
link = "https://www1.nseindia.com/archives/fo/mkt/fo" + final + ".zip"; 

driver = webdriver.Chrome();  
#goes to chrome and downloads NSE zip file
driver.get(link);
time.sleep(3);


zip_file_path = "C:\\Users\\Vineeeeeet\\Downloads\\fo" + final + ".zip";
extract_destination = "C:\\Users\\Vineeeeeet\\Downloads";

#extracts zip file from downloads folder.
with zipfile.ZipFile(zip_file_path, 'r') as zip_ref:
    zip_ref.extractall(extract_destination);

print("zip file extracted")
time.sleep(3);


csv_file_path = "C:\\Users\\Vineeeeeet\\Downloads\\fo" + final + ".csv"
csv_destination = "D:\\tempBliss_192.168.105.174_spider\\futures\\";

#moves to future folder.
shutil.copy(csv_file_path, csv_destination);

print("file copied to futures folder");
driver.quit();