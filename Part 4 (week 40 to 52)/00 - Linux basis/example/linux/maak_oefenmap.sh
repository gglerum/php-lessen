#!/bin/bash
# Maakt de map ~/oefenmap voor de opgaven. Opnieuw draaien zet alles terug.
set -eu

dir="$HOME/oefenmap"

# Alleen een map weggooien die dit script zelf heeft gemaakt
if [ -e "$dir" ] && [ ! -f "$dir/.oefenmap" ]; then
    echo "$dir bestaat al en is niet door dit script gemaakt. Ik doe niets." >&2
    exit 1
fi
rm -rf "$dir"

mkdir -p "$dir"/{.geheim,bibliotheek/{boeken,leden},logs,rommel,archief/{2024,2025/{kelder,zolder}},scripts}
touch "$dir/.oefenmap"

cat > "$dir/welkom.txt" <<'EOF'
Welkom bij de speurtocht.
De eerste aanwijzing is verstopt in deze map, maar je ziet hem niet zomaar.
EOF

cat > "$dir/.geheim/briefje.txt" <<'EOF'
Goed gevonden.
Iemand heeft in de logs een fout achtergelaten met het woord SCHAT erin.
EOF

printf 'Frank Herbert\nScience fiction\n1965\n' > "$dir/bibliotheek/boeken/dune.txt"
printf 'Jane Austen\nRoman\n1815\n' > "$dir/bibliotheek/boeken/emma.txt"
printf 'Harry Mulisch\nRoman\n1982\n' > "$dir/bibliotheek/boeken/De aanslag.txt"

cat > "$dir/bibliotheek/leden/leden.csv" <<'EOF'
naam,woonplaats,boeken
Anna,Leeuwarden,3
Bob,Sneek,1
Carla,Leeuwarden,5
Daan,Heerenveen,0
Eva,Sneek,2
Femke,Leeuwarden,4
EOF

# Een access log zoals een webserver die maakt: ip, pagina, statuscode
for i in $(seq 1 200); do
    if [ $((i % 7)) -eq 0 ]; then
        echo "10.0.0.66 /admin 404"
    elif [ $((i % 5)) -eq 0 ]; then
        echo "10.0.0.66 /login 401"
    elif [ $((i % 3)) -eq 0 ]; then
        echo "192.168.1.20 /books 200"
    else
        echo "192.168.1.$((i % 4 + 30)) / 200"
    fi
done > "$dir/logs/access.log"

cat > "$dir/logs/error.log" <<'EOF'
[08:00:01] INFO server gestart
[08:14:12] WARNING geheugen bijna vol
[09:02:44] ERROR database niet bereikbaar
[09:02:50] INFO opnieuw verbonden
[10:31:07] ERROR SCHAT: zoek in het archief naar een bestand dat op .map eindigt
[11:00:00] INFO backup klaar
EOF

cat > "$dir/archief/2025/zolder/schat.map" <<'EOF'
De schat zit in de map scripts. Hij wil alleen niet zomaar starten.
EOF
echo "oude rekeningen" > "$dir/archief/2024/rekeningen.txt"
echo "niets te zien" > "$dir/archief/2025/kelder/leeg.txt"

# Veel tijdelijke bestanden met een bestand ertussen dat moet blijven
for i in $(seq 1 25); do
    echo "tijdelijk $i" > "$dir/rommel/bestand$i.tmp"
done
echo "dit moet blijven" > "$dir/rommel/belangrijk.txt"

cat > "$dir/scripts/schat.sh" <<'EOF'
#!/bin/bash
echo "Gefeliciteerd $(whoami), je hebt de schat gevonden!"
EOF
chmod -x "$dir/scripts/schat.sh"

echo "Klaar. Begin met: cd ~/oefenmap"
