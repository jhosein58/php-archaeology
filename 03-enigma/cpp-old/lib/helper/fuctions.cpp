#include <string>
#include <iostream>
#include <vector>
using namespace std;

vector<string> slice(string str)
{
    vector<string> result;
    string temp = "";
    size_t start = str.find_first_not_of(" ");
    size_t end = str.find_last_not_of(" ");

    if (start == string::npos || end == string::npos)
    {
        return result;
    }

    str = str.substr(start, end - start + 1);

    for (int i = 0; i < str.length(); i++)
    {
        if (str[i] == ' ')
        {

            if (!temp.empty())
            {
                result.push_back(temp);
                temp = "";
            }
        }
        else
        {
            temp += str[i];
        }
    }

    if (!temp.empty())
    {
        result.push_back(temp);
    }

    return result;
}
