import pymysql# MySQL database configuration
db_config = {
    'host': '166.62.28.124',
    'user': 'blissquants',
    'password': 'bliss',
    'database': 'bliss',
    'cursorclass': pymysql.cursors.DictCursor
}

db_config1 = {
    'user': '24localbliss',
    'password': '',
    'host': 'localhost',
    'database': 'bliss',
    'cursorclass': pymysql.cursors.DictCursor

}


# Telegram bot credentials
TELEGRAM_BOT_TOKEN = '6173450880:AAGLGIRHJcEmmwXk7vOnyssDf-g84W6Du2g'
# #chat id for broadcast grp (upcoming result update)
TELEGRAM_CHAT_ID = '-1002054579741'
# #chat id for backend grp (BQ_NOtification)
# TELEGRAM_CHAT_ID_BQ_notification = '-1001918604628'
# TELEGRAM_CHAT_ID_shubham = '933602733'

TELEGRAM_CHAT_IDS = {
    'TELEGRAM_CHAT_ID_BQ_notification': '-1001918604628',
    'TELEGRAM_CHAT_ID_Delta_Market_update': '-1002054579741',
    'TELEGRAM_CHAT_shubham': '933602733',
    # Add more chat IDs as needed for different programs
}


