# !/ usr / bin / perl -w
if ((scalar @ARGV) != 3) {
    print "Usage: program x y density output_file\n";
    exit;
}

my $x = $ARGV[0];
my $y = $ARGV[1];
my $density = $ARGV[2];

open(my $fh, '>', "output_file") or die "Impossible d'ouvrir le fichier '$output_file' $!";

my $i = 0;
my $j = 0;

print $fh $y . "\n";

while ($i < $y) {
    $j = 0;
    while ($j < $x) {
        if (int(rand($y) * 2) < $density) {
            print $fh "o";
        } else {
            print $fh ".";
        }
        $j++;
    }
    print $fh "\n";
    $i++;
}

close($fh);

print "Fichier 'output_file' créé avec succès.\n";