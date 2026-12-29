// Enigma Programming language

#include <iostream>
#include <string>
#include <fstream>

#include "lib/helper/fuctions.cpp"

#include "lib/global.cpp"
int Global::test = 0;

#include "lib/interpreter.cpp"

using namespace std;

int main(int argc, char *argv[])
{
    if (argc != 2)
        return 0;

    ifstream file(argv[1]);

    if (!file.is_open())
        return 0;

    string line;
    while (getline(file, line))
    {
        if (interpret(line))
            break;
    }

    return 0;
}