#include <stdio.h>
#include <stdlib.h>
#include <time.h>

#define EMPTY   -1
#define VISITED 0
#define PATH    1
#define WALL    2
#define TP      3
#define HOLE    4
#define PLAYER  5

#define EASY    0
#define MEDIUM  1
#define HARD    2
#define INSANE  3
#define DEMON   4
#define EXTREME_DEMON   5

typedef struct {
    int dr, dc;
} Dir;

Dir DIRS[4] = { {-1,0}, {0,1}, {1,0}, {0,-1} };

typedef struct {
    int rows, cols;
} Size;

int randint(int a, int b) {
    return a + rand() % (b - a + 1);
}

int val;

Size get_size(int difficulty) {
    Size s;
    switch (difficulty) {
    case EASY:  val = randint(5, 7);  s.rows = val;  s.cols = val;  break;
    case MEDIUM:  val = randint(7, 9);  s.rows = val;  s.cols = val;  break;
    case HARD:    val = randint(9, 11); s.rows = val;  s.cols = val; break;
    case INSANE:  val = randint(11, 14); s.rows = val;  s.cols = val; break;
    case DEMON:  s.rows = 15;            s.cols = 15;            break;
    case EXTREME_DEMON:  s.rows = 20;            s.cols = 20;            break;
    default:     s.rows = 5;             s.cols = 5;             break;
    }
    return s;
}

int get_moves(int difficulty) {
    switch (difficulty) {
    case EASY:   return randint(5, 10);
    case MEDIUM: return randint(10, 15);
    case HARD:   return randint(15, 20);
    case INSANE: return randint(20, 25);
    case DEMON:  return randint(25, 35);
    case EXTREME_DEMON:  return randint(35, 45);
    default:     return 10;
    }
}

void get_start_pos(int rows, int cols, int* r, int* c) {
    *r = randint(0, rows - 1);
    *c = randint(0, cols - 1);
}

int get_cells(int** pl, int rows, int cols, int r, int c, Dir d) {
    int max_steps = 0;
    while (1) {
        int next_r = r + d.dr * (max_steps + 1);
        int next_c = c + d.dc * (max_steps + 1);
        if (0 <= next_r && next_r < rows && 0 <= next_c && next_c < cols) {
            if (pl[next_r][next_c] == WALL || pl[next_r][next_c] == PLAYER)
                break;
            max_steps++;
        }
        else break;
    }
    if (max_steps <= 0) return 0;
    if (max_steps == 1) return 1;
    return randint(1, max_steps);
}

int handle_deplacement(
    int** pl, int rows, int cols,
    int* r, int* c,
    Dir direction, Dir last_direction, int last_deplacement
) {
    int deplacement = get_cells(pl, rows, cols, *r, *c, direction);
    if (deplacement <= 0) return 0;
    if (last_direction.dr != 0 || last_direction.dc != 0) {
        if (direction.dr == -last_direction.dr && direction.dc == -last_direction.dc) {
            if (deplacement < last_deplacement) return 0;
        }
    }
    int dr = direction.dr, dc = direction.dc;
    int pr = *r, pc = *c;
    int* path_r = malloc(deplacement * sizeof(int));
    int* path_c = malloc(deplacement * sizeof(int));
    int path_len = 0;
    int nr = pr, nc = pc;
    for (int i = 0; i < deplacement; ++i) {
        nr += dr; nc += dc;
        if (0 <= nr && nr < rows && 0 <= nc && nc < cols &&
            pl[nr][nc] != WALL && pl[nr][nc] != PLAYER) {
            if (pl[nr][nc] != PATH) {
                path_r[path_len] = nr;
                path_c[path_len] = nc;
                path_len++;
            }
            pl[nr][nc] = PATH;
            pr = nr; pc = nc;
        }
    }
    // Place un mur juste après le chemin si possible
    nr = pr + dr; nc = pc + dc;
    if (0 <= nr && nr < rows && 0 <= nc && nc < cols) {
        if (pl[nr][nc] == PATH) {
            // Annule tout le déplacement
            for (int i = 0; i < path_len; ++i)
                pl[path_r[i]][path_c[i]] = EMPTY;
            free(path_r); free(path_c);
            return 0;
        }
        if (pl[nr][nc] == EMPTY && !(last_direction.dr == 0 && last_direction.dc == 0 &&
            abs(nr - *r) + abs(nc - *c) == 1)) {
            pl[nr][nc] = WALL;
        }
    }
    *r = pr; *c = pc;
    free(path_r); free(path_c);
    return deplacement;
}

void flatten(int** pl, int rows, int cols) {
    printf("[%d, %d, ", rows, cols);
    for (int i = 0; i < rows; ++i)
        for (int j = 0; j < cols; ++j)
            printf("%d%s", pl[i][j], (i == rows - 1 && j == cols - 1) ? "]\n" : ", ");
}

int** alloc_grid(int rows, int cols) {
    int** pl = malloc(rows * sizeof(int*));
    for (int i = 0; i < rows; ++i) {
        pl[i] = malloc(cols * sizeof(int));
        for (int j = 0; j < cols; ++j)
            pl[i][j] = EMPTY;
    }
    return pl;
}

void free_grid(int** pl, int rows) {
    for (int i = 0; i < rows; ++i) free(pl[i]);
    free(pl);
}

float get_proba_tp(int difficulty) {
    switch (difficulty) {
    case EASY:   return 0.1;
    case MEDIUM: return 0.33;
    case HARD:   return 0.67;
    case INSANE: return 1.0;
    case DEMON:  return 1.0;
    case EXTREME_DEMON:  return 1.0;
    default:     return 0.5;
    }
}

float get_proba_holes(int difficulty) {
    switch (difficulty) {
    case EASY:   return 0.1;
    case MEDIUM: return 0.33;
    case HARD:   return 0.67;
    case INSANE: return 1.0;
    case DEMON:  return 1.0;
    case EXTREME_DEMON:  return 1.0;
    default:     return 0.5;
    }
}

// Structure pour stocker une position
typedef struct {
    int r, c;
} Position;

// Fonction pour ajouter des téléporteurs au labyrinthe
void add_teleporters(int** pl, int rows, int cols, Position player_start_pos, float proba_tp) {
    // Décider si on place des TPs selon la probabilité
    if ((float)rand() / RAND_MAX >= proba_tp) {
        return;
    }

    // Collecter toutes les positions PATH, en excluant la position de départ du joueur
    Position* path_positions = NULL;
    int path_count = 0;

    for (int r = 0; r < rows; r++) {
        for (int c = 0; c < cols; c++) {
            if (pl[r][c] == PATH && !(r == player_start_pos.r && c == player_start_pos.c)) {
                path_count++;
                path_positions = realloc(path_positions, path_count * sizeof(Position));
                path_positions[path_count - 1].r = r;
                path_positions[path_count - 1].c = c;
            }
        }
    }

    if (path_count < 2) {
        free(path_positions);
        return; // Pas assez de places pour une paire de TPs
    }

    // Mélanger les positions
    for (int i = path_count - 1; i > 0; i--) {
        int j = randint(0, i);
        Position temp = path_positions[i];
        path_positions[i] = path_positions[j];
        path_positions[j] = temp;
    }

    // Essayer de placer une paire de TPs
    for (int i = 0; i < path_count - 1; i++) {
        Position pos1 = path_positions[i];

        for (int j = i + 1; j < path_count; j++) {
            Position pos2 = path_positions[j];

            // Placer temporairement les TPs
            int original_val1 = pl[pos1.r][pos1.c];
            int original_val2 = pl[pos2.r][pos2.c];
            pl[pos1.r][pos1.c] = TP;
            pl[pos2.r][pos2.c] = TP;

            // Vérifier les routes d'échappement immédiates pour les deux TPs
            int escape1_exists = 0;
            for (int d = 0; d < 4; d++) {
                int nr = pos1.r + DIRS[d].dr;
                int nc = pos1.c + DIRS[d].dc;
                if (0 <= nr && nr < rows && 0 <= nc && nc < cols && pl[nr][nc] == PATH) {
                    escape1_exists = 1;
                    break;
                }
            }

            int escape2_exists = 0;
            if (escape1_exists) {
                for (int d = 0; d < 4; d++) {
                    int nr = pos2.r + DIRS[d].dr;
                    int nc = pos2.c + DIRS[d].dc;
                    if (0 <= nr && nr < rows && 0 <= nc && nc < cols && pl[nr][nc] == PATH) {
                        escape2_exists = 1;
                        break;
                    }
                }
            }

            // Vérifier si les TPs sont sur la même ligne/colonne et s'il n'y a que des PATH entre eux
            int is_trapped_on_line = 0;
            if (escape1_exists && escape2_exists) {
                // Même ligne
                if (pos1.r == pos2.r) {
                    int all_path_between = 1;
                    if (abs(pos1.c - pos2.c) > 1) { // Considérer uniquement si les TPs ne sont pas adjacents
                        for (int c_check = (pos1.c < pos2.c ? pos1.c : pos2.c) + 1;
                            c_check < (pos1.c > pos2.c ? pos1.c : pos2.c); c_check++) {
                            if (pl[pos1.r][c_check] != PATH) {
                                all_path_between = 0;
                                break;
                            }
                        }
                        if (all_path_between) {
                            is_trapped_on_line = 1;
                        }
                    }
                }
                // Même colonne
                else if (pos1.c == pos2.c) {
                    int all_path_between = 1;
                    if (abs(pos1.r - pos2.r) > 1) { // Considérer uniquement si les TPs ne sont pas adjacents
                        for (int r_check = (pos1.r < pos2.r ? pos1.r : pos2.r) + 1;
                            r_check < (pos1.r > pos2.r ? pos1.r : pos2.r); r_check++) {
                            if (pl[r_check][pos1.c] != PATH) {
                                all_path_between = 0;
                                break;
                            }
                        }
                        if (all_path_between) {
                            is_trapped_on_line = 1;
                        }
                    }
                }
            }

            // Placement réussi si les deux TPs ont une échappatoire et ne sont pas en ligne avec uniquement des PATH entre eux
            if (escape1_exists && escape2_exists && !is_trapped_on_line) {
                free(path_positions);
                return;
            }
            else {
                // Revenir à l'état précédent si le placement crée un piège
                pl[pos1.r][pos1.c] = original_val1;
                pl[pos2.r][pos2.c] = original_val2;
            }
        }
    }

    free(path_positions);
}

int** gen(int difficulty, Size s) {
    int rows = s.rows, cols = s.cols;
    int** pl = alloc_grid(rows, cols);
    int r, c;
    get_start_pos(rows, cols, &r, &c);
    pl[r][c] = PLAYER;
    Position player_pos = { r, c };

    int moves = get_moves(difficulty);
    float proba_tp = get_proba_tp(difficulty);
    float proba_holes = get_proba_holes(difficulty);

    Dir last_direction = { 0, 0 };
    int last_deplacement = 0;

    int i = 0, max_fails = 10000, fails = 0;
    while (i < moves && fails < max_fails) {
        Dir dirs[4];
        for (int d = 0; d < 4; ++d) dirs[d] = DIRS[d];
        // Shuffle directions
        for (int d = 3; d > 0; --d) {
            int j = randint(0, d);
            Dir tmp = dirs[d]; dirs[d] = dirs[j]; dirs[j] = tmp;
        }
        int found_move = 0;
        for (int d = 0; d < 4; ++d) {
            int nr = r, nc = c;
            int dep = handle_deplacement(pl, rows, cols, &nr, &nc, dirs[d], last_direction, last_deplacement);
            if (dep > 0 && (nr != r || nc != c)) {
                last_direction = dirs[d];
                last_deplacement = abs(nr - r) + abs(nc - c);
                r = nr; c = nc;
                found_move = 1;
                break;
            }
        }
        if (found_move) {
            i++;
            fails = 0;
        }
        else {
            fails++;
        }
    }
    if (fails >= max_fails) {
        free_grid(pl, rows);
        return NULL;
    }

    // Ajout des téléporteurs
    add_teleporters(pl, rows, cols, player_pos, proba_tp);

    // Remplacer EMPTY par WALL
    for (int r_idx = 0; r_idx < rows; r_idx++) {
        for (int c_idx = 0; c_idx < cols; c_idx++) {
            if (pl[r_idx][c_idx] == EMPTY) {
                pl[r_idx][c_idx] = WALL;
            }
        }
    }

    return pl;
}

int main(int argc, char** argv) {
    srand(time(NULL));
    int difficulty = HARD;
    if (argc == 2) difficulty = atoi(argv[1]);
    Size s = get_size(difficulty);
    int** pl = gen(difficulty, s);
    if (pl == NULL) {
        printf("Generation failed (too many fails)\n");
        return 1;
    }
    flatten(pl, s.rows, s.cols);
    free_grid(pl, s.rows);
    return 0;
}