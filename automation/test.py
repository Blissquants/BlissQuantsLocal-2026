

from selenium import webdriver  
from selenium.webdriver.common.keys import Keys
from selenium.webdriver.common.by import By
import time
import os
import shutil

# driver = webdriver.Chrome("./chromedriver");
# driver.get("https://smallseotools.com/online-video-downloader/");  
# time.sleep(15);
# downloadButton = driver.find_element(By.XPATH, '//*[@id="video-downloader-form"]/div[3]/button');
# downloadButton.click();

# source = "C:\\Users\\Devarshee\\Downloads\\";
# files = os.listdir(r"C:\\Users\\Devarshee\\Downloads")
# destination = "F:\\test";

# for file in files:
#     if file == "index.pdf":
#         shutil.copy(source+file, destination);

    # print(file);





for i in range(0, 1):
    driver = webdriver.Chrome();
    driver.get('https://www.linkedin.com');
    time.sleep(3);
    driver.quit();
# driver.("https://www.google.com")
# driver.get("https://google.com");
# # time.sleep(5);
# searchBar = driver.find_element(By.XPATH, '/html/body/div[1]/div[3]/form/div[1]/div[1]/div[1]/div/div[2]/input');
# searchBar.send_keys("cricket");
# searchBar.send_keys(Keys.ENTER);

# time.sleep(10);
# final = driver.find_element(By.XPATH, '//*[@id="sports-app"]/div/div[3]/div/table/tbody/tr[1]/td[1]/div/div/div/table/tbody/tr[2]/td[1]/div/span');
# final.click();


#extract file from zip file 

# file_path = "D:\\chrome webdrivers\\chromedriver_win32.zip";
# destination = "D:\\fortestzip";

# import zipfile
# with zipfile.ZipFile(file_path, 'r') as zip_ref:
#     zip_ref.extractall(destination)


#







#code for automate bhavcopy

# from selenium import webdriver
# from selenium.webdriver.common.keys import Keys
# from selenium.webdriver.common.by import By
# import time
# import os
# import shutil
# import zipfile

# def zip_the_file(file):
#     file_path = "C:\\Users\\Devarshee\\Downloads\\bhavcopy.zip";
#     destination = "path to the extract the zip file";

#     with zipfile.ZipFile(file_path, 'r') as zip_ref:
#         zip_ref.extractall(destination)

# driver = webdriver.Chrome();
# link_for_download_bhav_copy = "according_to_date_NSE_link";
# driver.get(link_for_download_bhav_copy);
# path_of_download = "C:\\Users\\Devarshee\\Downloads";

# files = os.listdir(path_of_download);
# for file in files:
#     if file == "our today's date file":
#         zip_the_file(file)


# driver.get("https://blissquants.com/admin");
# button_to_be_clicked = driver.find_element(By.XPATH, "path of that button");
# button_to_be_clicked.click();






# we need link for downloading bhav copy 
# need path where this bhavcopy.zip file downloaded
# need path where this bhavcopy.zip file should be unzip 
# need address of admin page where we have to click that button
