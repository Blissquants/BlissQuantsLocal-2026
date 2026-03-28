import pymysql
from config import *

# Define your database connection function
def create_mysql_connection(host, user, password, database):
    return pymysql.connect(host=host, user=user, password=password, database=database)

def update_database(db_host, db_user, db_password, db_name, user_input):
    try:
        user_input_caps = user_input.upper()

        # Generate table names based on user input
        table_names = [f"fut_{user_input}", f"nse_vol_{user_input}", f"op_{user_input}", f"vol_{user_input}"]

        # Establish a database connection
        connection = create_mysql_connection(db_host, db_user, db_password, db_name)

        if connection:
            cursor = connection.cursor()

            insert_query = f"INSERT INTO companies (c_name) VALUES ('{user_input_caps}')"
            cursor.execute(insert_query)

            for table_name in table_names:
                sbin_table_name = table_name.replace(f"_{user_input}", "_sbin")
                get_schema_query = f"SHOW CREATE TABLE {sbin_table_name}"
                cursor.execute(get_schema_query)
                schema = cursor.fetchone()[1]

                schema = schema.replace(sbin_table_name, table_name)
                cursor.execute(schema)

                print(f"Table '{table_name}' created successfully in {db_name}!")

            connection.commit()
            cursor.close()
            connection.close()

        else:
            print(f"Failed to establish a connection to the {db_name} database.")
            return False
    except pymysql.MySQLError as e:
        print(f"Error: {e}")
        return False
    return True

# Take user input
user_input = input("Enter a keyword (e.g., 'doms'): ")

update_db1 = update_database(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME, user_input)

if not update_db1:
    print("Failed to update database1")

update_db2 = update_database(DB_HOST1, DB_USER1,DB_PASSWORD1, DB_NAME1, user_input)

if not update_db2:
    print("Failed to update database2")
