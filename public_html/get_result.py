import pandas as pd
import pymysql as mdb
import datetime
import config
from creds import TELEGRAM_CHAT_IDS
# from telegram_bot import send_telegram_message

# Load data from the locally saved CSV file
# csv_file_path = 'D:/Results.csv'  # Replace this with your file path
csv_file_path = 'C:/Falguni/BlissQuants/Morning_Data_Upload/Result_Data/Results.csv'
fo_lot = pd.read_csv(csv_file_path)

# Establish connection to the first local database
conn_local = mdb.connect(host=config.DB_HOST, user=config.DB_USER, password=config.DB_PASSWORD,
                         db=config.DB_NAME, charset='utf8mb4', autocommit=True,
                         cursorclass=mdb.cursors.DictCursor)
cursor_local = conn_local.cursor()

# Establish connection to the remote database
conn_remote = mdb.connect(host=config.DB_HOST1, user=config.DB_USER1, password=config.DB_PASSWORD1,
                          db=config.DB_NAME1, charset='utf8mb4', autocommit=True,
                          cursorclass=mdb.cursors.DictCursor)
cursor_remote = conn_remote.cursor()

# Fetch 'c_name' values from the companies table from the remote database
cursor_remote.execute("SELECT c_name FROM `companies`")
company_names_remote = [row['c_name'] for row in cursor_remote.fetchall()]

# Fetch 'c_name' values from the companies table from the local database
cursor_local.execute("SELECT c_name FROM `companies`")
company_names_local = [row['c_name'] for row in cursor_local.fetchall()]

error_occurred = False

# Iterate through each row in the CSV file
for index, row in fo_lot.iterrows():
    security_name = row['Security Name']

    # Check if the 'Security Name' from CSV exists in the 'companies' table of remote database
    if security_name in company_names_remote:
        company_name = row['Company name']
        result_date = row['Result Date']

        # date1 = datetime.datetime.strptime(result_date, "%d %b %Y").date().strftime("%Y-%m-%d")
        # date1 = datetime.datetime.strptime(result_date, "%d-%b-%y").date().strftime("%Y-%m-%d")
        date1 = datetime.datetime.strptime(str(result_date).strip(), "%d %b %Y").strftime("%Y-%m-%d")

        try:
            # Insert or update data in remote database
            query_remote = "INSERT INTO `earning2` VALUES (Default, %s, %s, %s, '00:00:00','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0') ON DUPLICATE KEY UPDATE time = '00:00:00'"
            cursor_remote.execute(query_remote, (security_name, company_name, date1))

            # Insert or update data in local database
            query_local = "INSERT INTO `earning2` VALUES (Default, %s, %s, %s, '00:00:00','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0') ON DUPLICATE KEY UPDATE time = '00:00:00'"
            cursor_local.execute(query_local, (security_name, company_name, date1))

        except Exception as e:
            error_occurred = True
            error_message = "Error occurred during insertion: {}".format(str(e))
            # send_telegram_message(error_message,TELEGRAM_CHAT_IDS['TELEGRAM_CHAT_ID_BQ_notification'])
            break  # Exit the loop if an error occurs
# Close the database connections
conn_local.close()
conn_remote.close()

# Sending Telegram message after successful update of all records
if not error_occurred:
    success_message = "Results have been successfully updated."
    # send_telegram_message(success_message,TELEGRAM_CHAT_IDS['TELEGRAM_CHAT_ID_BQ_notification'])

