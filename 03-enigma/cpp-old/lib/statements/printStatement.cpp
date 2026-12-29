#include <string>
#include <iostream>
#include "../statement.cpp"

using namespace std;

class PrintStatement : public Statement
{
private:
    string prompt;

public:
    PrintStatement(string prompt) : prompt(prompt) {}
    void execute() override
    {
        cout << prompt << endl;
    }
};