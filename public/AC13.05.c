void tri_bulles(int T[], int n){
    int ech=1;
    int i,j;
    i = n; //n = taille du tableau T
    while (i>0 && ech == 1){ //On parcour tout le tableau pour trouver le maximum
        ech = 0;
        j = 0;
        while (j < i-1){ 
        if (T[j] > T[j+1]){
            echanger(&T[j],&T[j+1]);
            ech = 1;
        }
        j = j + 1;
        }
        i = i - 1;
    }
}
