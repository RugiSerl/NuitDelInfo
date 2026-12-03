import csv
import os
from pathlib import Path

TABLES_FOLDER="tables"
OUTPUT_FILE="../.temp/INSERT_INTO.sql"

def dfs_sort(graph, e, visited, stack):
    visited[e] = True
    for succ in graph[e]:
        if not visited[succ]:
            dfs_sort(graph, succ, visited, stack)
    stack.insert(0, e)

def topo_sort(graph: dict):
    visited = dict([[e, False] for e in graph])
    stack = []

    for e in graph.keys():
        if not visited[e]:
            dfs_sort(graph, e, visited, stack)

    return stack

def get_header(table: str):
    f = open(TABLES_FOLDER+"/"+table+'.csv', 'r')
    csvFile = csv.reader(f)
    header = next(csvFile)
    f.close()
    return header

def primary_key(table):
    return table.rsplit('_',1)[1]+"_id"

def is_primary_key(table,key):
    return key == primary_key(table)

def gen_table(table: str) -> str:
    openFile = open(TABLES_FOLDER+"/"+table+'.csv', 'r')
    csvFile = csv.reader(openFile)
    header = next(csvFile)
    headers = map((lambda x: '`'+x+'`'), header)
    insert = 'INSERT INTO '+table+' (' + ", ".join(headers) + ") VALUES "
    res = ""
    for row in csvFile:
        values = []
        for i in range(0, len(row)):
            field = row[i].replace("'", "\\'") # On échappe les caractères "'"
            if table=="t_commentaire_com" and header[i] == "tic_id":
                values.append(str(int(field)+1))
            elif "_code" in header[i] and header[i] != "pre_code_postal" and header[i] != "oxp_code":
                values.append("'"+str(hash("".join(row)))[1:11]+"'")
            elif field == "":
                values.append("Null")
            elif header[i] == "cpt_mdp":
                values.append("sha2('"+field+"',512)")
            elif "_id" in header[i] or "prix" in header[i]: # On essaie d'entrer un entier 
                values.append(field)
            else: # On a une chaîne de caractères/date
                values.append("\'"+field+"\'")
        res += insert +"("+ ", ".join(values) +");\n"
    openFile.close()
    return res

if __name__ == '__main__':
    Path(OUTPUT_FILE.rsplit("/",1)[0]).mkdir(parents=True, exist_ok=True)
    f = open(OUTPUT_FILE, mode='w')
    tables = [table.rsplit(".",1)[0] for table in os.listdir(TABLES_FOLDER)]

    # On doit juste faire un petit tri topologique pour faire les inserts dans le bon ordre
    tables_from_primary_key = dict([[primary_key(table), table] for table in tables])
    dep_graph = dict(map(lambda x: [primary_key(x), list(filter(lambda y: not is_primary_key(x,y) and "id" in y , get_header(x)))], tables))
    tables_sorted = map(lambda x: tables_from_primary_key[x], reversed(topo_sort(dep_graph)))
    for table in tables_sorted:
        s = gen_table(table) + "\n"
        f.write(s)
    f.close()