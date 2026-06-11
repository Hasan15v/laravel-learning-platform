import random
import sys
sys.stdout.reconfigure(encoding='utf-8') 

player = [
    ("حسن", "توري"),
    ("اوس", "اسماعيل"),
    ("ايوب", "شاكر"),
    ("علي نجاة", "محمد الكهربائي"),
    ("نجاة", "شعراوي"),
    ("يونس", "امير"),
    ("احمد الكولجي", "محمد الكولجي")
]

team1 = []
team2 = []

for a, b in player:
    if random.choice([True, False]):
        team1.append(a)
        team2.append(b)
    else:
        team1.append(b)
        team2.append(a)

print("Team 1:")
for player in team1:
    print("-", player)

print("\nTeam 2:")
for player in team2:
    print("-", player)
