#include <string>
#include <iostream>
#include <sstream>
#include <vector>

#include "statements/printStatement.cpp"

using namespace std;

bool interpret(string segment)
{
    if (segment.length() > 2 and slice(segment)[0] == "print")
    {
        segment.erase(0, 6);
        PrintStatement printStatement(segment);
        printStatement.execute();
    }

    return false;
}